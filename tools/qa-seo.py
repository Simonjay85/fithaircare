#!/usr/bin/env python3
"""Offline checks for saved FITHaircare HTML snapshots.

This tool reads local files only. It does not fetch URLs, load a browser, or
validate HTTP headers, robots.txt, sitemaps, rendered layout, or search-engine
indexing.
"""

from __future__ import annotations

import argparse
import json
import re
import sys
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urlsplit


def reject_constant(value: str) -> None:
    raise ValueError(f"Invalid JSON constant {value}")


def schema_context(value: object) -> bool:
    if isinstance(value, list):
        return any(schema_context(item) for item in value)
    if isinstance(value, dict):
        return schema_context(value.get("@vocab"))
    return isinstance(value, str) and bool(re.fullmatch(r"https?://schema[.]org/?", value, re.I))


class SavedPageParser(HTMLParser):
    """Collect SEO-relevant elements without external HTML dependencies."""

    def __init__(self) -> None:
        super().__init__(convert_charrefs=True)
        self.in_head = False
        self.in_title = False
        self.title_count = 0
        self.title_parts: list[str] = []
        self.meta: dict[str, list[str]] = {
            "description": [],
            "robots": [],
            "googlebot": [],
            "viewport": [],
        }
        self.canonicals: list[str] = []
        self.json_ld: list[str] = []
        self._json_ld_active = False
        self._json_ld_parts: list[str] = []

    def handle_starttag(self, tag: str, attrs: list[tuple[str, str | None]]) -> None:
        tag = tag.lower()
        attr = {name.lower(): value or "" for name, value in attrs}

        if tag == "head":
            self.in_head = True

        if tag == "title" and self.in_head:
            self.title_count += 1
            self.in_title = True

        if tag == "meta" and self.in_head:
            name = attr.get("name", "").strip().casefold()
            if name in self.meta:
                self.meta[name].append(attr.get("content", "").strip())

        if tag == "link" and self.in_head:
            rel_values = set(attr.get("rel", "").casefold().split())
            if "canonical" in rel_values:
                self.canonicals.append(attr.get("href", "").strip())

        if tag == "script" and attr.get("type", "").split(";", 1)[0].strip().casefold() == "application/ld+json":
            self._json_ld_active = True
            self._json_ld_parts = []

    def handle_endtag(self, tag: str) -> None:
        tag = tag.lower()
        if tag == "title":
            self.in_title = False
        if tag == "head":
            self.in_head = False
        if tag == "script" and self._json_ld_active:
            self.json_ld.append("".join(self._json_ld_parts).strip())
            self._json_ld_active = False
            self._json_ld_parts = []

    def handle_data(self, data: str) -> None:
        if self.in_title:
            self.title_parts.append(data)
        if self._json_ld_active:
            self._json_ld_parts.append(data)

    def close(self) -> None:
        super().close()
        if self._json_ld_active:
            self.json_ld.append("".join(self._json_ld_parts).strip())
            self._json_ld_active = False


def _is_absolute_http_url(value: str) -> bool:
    try:
        parsed = urlsplit(value)
        hostname = parsed.hostname
    except ValueError:
        return False
    return (
        parsed.scheme.casefold() in {"http", "https"}
        and bool(hostname)
        and parsed.username is None
        and parsed.password is None
        and not any(character.isspace() for character in value)
    )


def _schema_values(value: object, types: set[str], contexts: list[object]) -> None:
    if isinstance(value, dict):
        if "@context" in value:
            contexts.append(value["@context"])
        schema_type = value.get("@type")
        if isinstance(schema_type, str):
            types.add(_normalize_schema_type(schema_type))
        elif isinstance(schema_type, list):
            types.update(_normalize_schema_type(item) for item in schema_type if isinstance(item, str))
        for key, child in value.items():
            if key not in {"@context", "@type"}:
                _schema_values(child, types, contexts)
    elif isinstance(value, list):
        for child in value:
            _schema_values(child, types, contexts)


def _normalize_schema_type(value: str) -> str:
    value = value.strip().rstrip("/")
    return re.split(r"[/#:]", value)[-1].casefold()


def _robots_tokens(values: list[str]) -> set[str]:
    tokens: set[str] = set()
    for value in values:
        tokens.update(token.casefold() for token in re.findall(r"[a-zA-Z0-9_-]+", value))
    return tokens


def inspect_page(path: Path, spec: dict[str, object]) -> list[str]:
    label = str(spec.get("file", path.name))
    errors: list[str] = []
    try:
        html = path.read_text(encoding="utf-8-sig")
    except (OSError, UnicodeError) as exc:
        return [f"{label}: không đọc được HTML UTF-8: {exc}"]

    parser = SavedPageParser()
    try:
        parser.feed(html)
        parser.close()
    except Exception as exc:  # HTMLParser errors should be reported with the file.
        return [f"{label}: không phân tích được HTML: {exc}"]

    title = " ".join("".join(parser.title_parts).split())
    if parser.title_count != 1 or not title:
        errors.append(f"{label}: cần đúng 1 <title> không rỗng trong <head> (tìm thấy {parser.title_count}).")

    descriptions = parser.meta["description"]
    if len(descriptions) != 1 or not descriptions[0]:
        errors.append(f"{label}: cần đúng 1 meta description không rỗng trong <head> (tìm thấy {len(descriptions)}).")

    canonicals = parser.canonicals
    if len(canonicals) != 1 or not canonicals[0]:
        errors.append(f"{label}: cần đúng 1 canonical có href trong <head> (tìm thấy {len(canonicals)}).")
    else:
        canonical = canonicals[0]
        if not _is_absolute_http_url(canonical):
            errors.append(f"{label}: canonical phải là URL HTTP(S) tuyệt đối: {canonical!r}.")
        else:
            parsed = urlsplit(canonical)
            if parsed.query or parsed.fragment:
                errors.append(f"{label}: canonical không được có query hoặc fragment: {canonical!r}.")
        expected = spec.get("canonical")
        if not isinstance(expected, str) or not _is_absolute_http_url(expected):
            errors.append(f"{label}: manifest phải khai báo canonical HTTP(S) tuyệt đối.")
        elif canonical != expected:
            errors.append(f"{label}: canonical không khớp manifest (HTML={canonical!r}, manifest={expected!r}).")

    viewports = parser.meta["viewport"]
    if len(viewports) != 1 or not viewports[0]:
        errors.append(f"{label}: cần đúng 1 meta viewport không rỗng trong <head> (tìm thấy {len(viewports)}).")
    elif not re.search(r"(?:^|,)\s*width\s*=\s*device-width\b", viewports[0], flags=re.IGNORECASE):
        errors.append(f"{label}: viewport phải khai báo width=device-width.")

    for name in ("robots", "googlebot"):
        values = parser.meta[name]
        if len(values) > 1:
            errors.append(f"{label}: có nhiều hơn 1 meta {name} (tìm thấy {len(values)}).")
        if values and not values[0]:
            errors.append(f"{label}: meta {name} có content rỗng.")
        tokens = _robots_tokens(values)
        if "index" in tokens and ("noindex" in tokens or "none" in tokens):
            errors.append(f"{label}: meta {name} có chỉ thị index mâu thuẫn với noindex/none.")

    if not isinstance(spec.get("indexable"), bool):
        errors.append(f"{label}: manifest phải khai báo indexable là true hoặc false.")
    else:
        noindex = bool(_robots_tokens(parser.meta["robots"] + parser.meta["googlebot"]) & {"noindex", "none"})
        if spec["indexable"] and noindex:
            errors.append(f"{label}: manifest đánh dấu indexable nhưng meta robots/googlebot có noindex/none.")
        if not spec["indexable"] and not noindex:
            errors.append(f"{label}: manifest đánh dấu không indexable nhưng HTML thiếu noindex/none.")

    raw_expected_types = spec.get("schema_types")
    if not isinstance(raw_expected_types, list) or any(not isinstance(item, str) or not item.strip() for item in raw_expected_types):
        errors.append(f"{label}: manifest phải khai báo schema_types là danh sách chuỗi (có thể rỗng).")
        expected_types: set[str] = set()
    else:
        expected_types = {_normalize_schema_type(item) for item in raw_expected_types}

    found_types: set[str] = set()
    for number, source in enumerate(parser.json_ld, start=1):
        if not source:
            errors.append(f"{label}: JSON-LD #{number} rỗng.")
            continue
        try:
            data = json.loads(source, parse_constant=reject_constant)
        except json.JSONDecodeError as exc:
            errors.append(f"{label}: JSON-LD #{number} sai JSON tại dòng {exc.lineno}, cột {exc.colno}.")
            continue
        except ValueError:
            errors.append(f"{label}: JSON-LD #{number} sai JSON do giá trị số không hợp lệ.")
            continue
        script_types: set[str] = set()
        contexts: list[object] = []
        _schema_values(data, script_types, contexts)
        if not script_types:
            errors.append(f"{label}: JSON-LD #{number} không có @type.")
        if not any(schema_context(context) for context in contexts):
            errors.append(f"{label}: JSON-LD #{number} thiếu @context thuộc schema.org.")
        found_types.update(script_types)

    missing_types = sorted(expected_types - found_types)
    if missing_types:
        errors.append(f"{label}: thiếu schema @type theo manifest: {', '.join(missing_types)}.")

    return errors


def load_manifest(path: Path) -> tuple[dict[str, object] | None, str | None]:
    try:
        manifest = json.loads(path.read_text(encoding="utf-8"), parse_constant=reject_constant)
    except (OSError, ValueError) as exc:
        return None, f"không đọc được manifest JSON: {exc}"
    if not isinstance(manifest, dict):
        return None, "manifest phải là đối tượng JSON."
    if manifest.get("version") != 1:
        return None, "manifest phải dùng version 1."
    if not isinstance(manifest.get("pages"), list) or not manifest["pages"]:
        return None, "manifest phải có pages là danh sách không rỗng."
    return manifest, None


def audit(html_dir: Path, manifest_path: Path) -> tuple[list[str], int]:
    errors: list[str] = []
    if not html_dir.is_dir():
        return [f"thư mục HTML không tồn tại: {html_dir}"], 0

    manifest, manifest_error = load_manifest(manifest_path)
    if manifest_error or manifest is None:
        return [manifest_error or "manifest không hợp lệ."], 0

    root = html_dir.resolve()
    actual_files: set[str] = set()
    for path in html_dir.rglob("*"):
        if path.is_file() and path.suffix.casefold() in {".html", ".htm"}:
            try:
                actual_files.add(path.resolve().relative_to(root).as_posix())
            except ValueError:
                errors.append(f"HTML nằm ngoài thư mục đầu vào qua liên kết: {path}.")

    declared_files: set[str] = set()
    page_count = 0
    for index, spec in enumerate(manifest["pages"], start=1):
        if not isinstance(spec, dict):
            errors.append(f"manifest.pages[{index - 1}] phải là đối tượng.")
            continue
        rel_value = spec.get("file")
        if not isinstance(rel_value, str) or not rel_value.strip():
            errors.append(f"manifest.pages[{index - 1}] thiếu file.")
            continue
        rel = Path(rel_value)
        if rel.is_absolute() or ".." in rel.parts:
            errors.append(f"manifest.pages[{index - 1}] có đường dẫn file không an toàn: {rel_value!r}.")
            continue
        rel_name = rel.as_posix()
        if rel_name in declared_files:
            errors.append(f"manifest khai báo file trùng: {rel_name}.")
            continue
        declared_files.add(rel_name)
        page_path = html_dir / rel
        try:
            page_path.resolve().relative_to(root)
        except ValueError:
            errors.append(f"file nằm ngoài thư mục HTML qua liên kết: {rel_name}.")
            continue
        if not page_path.is_file():
            errors.append(f"manifest khai báo file không tồn tại: {rel_name}.")
            continue
        if page_path.suffix.casefold() not in {".html", ".htm"}:
            errors.append(f"manifest file không có đuôi .html/.htm: {rel_name}.")
            continue
        page_count += 1
        errors.extend(inspect_page(page_path, spec))

    for rel_name in sorted(actual_files - declared_files):
        errors.append(f"HTML chưa được khai báo trong manifest: {rel_name}.")
    for rel_name in sorted(declared_files - actual_files):
        # Missing file is already reported above; this catches path spelling mismatches.
        if not (html_dir / rel_name).is_file():
            continue
        errors.append(f"file manifest không khớp đường dẫn HTML đã quét: {rel_name}.")

    return errors, page_count


def main(argv: list[str] | None = None) -> int:
    parser = argparse.ArgumentParser(
        description="Kiểm tra SEO cơ bản từ HTML đã lưu và manifest, hoàn toàn offline."
    )
    parser.add_argument("--html-dir", required=True, type=Path, help="thư mục chứa các file .html đã lưu")
    parser.add_argument("--manifest", required=True, type=Path, help="manifest JSON khai báo URL và kỳ vọng từng trang")
    args = parser.parse_args(argv)

    errors, page_count = audit(args.html_dir, args.manifest)
    if errors:
        for error in errors:
            print(f"FAIL: {error}")
        print(f"KẾT QUẢ: {page_count} trang đã kiểm tra, {len(errors)} lỗi.")
        return 1
    print(f"PASS: {page_count} trang; title, description, canonical, JSON-LD, chỉ thị index và viewport đạt manifest.")
    print("Lưu ý: đây là kiểm tra HTML đã lưu, không xác nhận HTTP, robots.txt, sitemap, bố cục trình duyệt hay Google index.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
