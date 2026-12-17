#!/usr/bin/env python3
"""Offline QA validation for the FIT Haircare VN 2026-12 master JSON.

Usage:
    python3 qa-master.py <master.json>

The JSON file must be an object with two arrays:

* ``keywords`` -- objects with fields ``id, keyword, volume, kd, cpc,
  seed, cluster, target``.
* ``articles`` -- objects with fields ``id, month, week, day, keyword,
  title, url, cluster, product, links, brief`` where ``links`` is an
  array of URL strings.

Checks (all offline, standard library only):

* at least 500 unique normalized keywords carrying metrics; ``volume``
  is a required non-negative integer, ``kd``/``cpc`` may be ``null``
  or a non-negative number;
* exactly 120 articles with unique titles, unique URLs and unique
  main keywords; every article's main keyword exists in ``keywords``
  with a matching ``target`` (the keyword's ``target`` must match the
  article URL, its path form, the article cluster, or the article id)
  and a matching ``cluster``;
* month counts exactly month 2 = 30, month 3 = 40, month 4 = 50;
* ``week`` is the absolute week number 5-16, ``day`` is an integer
  1-7, and at most 3 articles share any ``(week, day)`` slot;
* ``product`` is an absolute ``https`` URL on ``fithaircare.vn``
  (the ``www`` host is accepted) and every entry in ``links`` is
  internal (same-host absolute URL, root-relative, or relative path).

Normalization for keyword/title comparisons is Unicode NFC,
case-folded, stripped, with inner whitespace collapsed. Matching ids
must be unique within each array. Exit code 0 means PASS, 1 means
FAIL (validation or unreadable/invalid input), 2 means usage error.
"""

from __future__ import annotations

import json
import re
import sys
import unicodedata
from collections import Counter
from urllib.parse import urlparse

KEYWORD_FIELDS = ("id", "keyword", "volume", "kd", "cpc", "seed", "cluster", "target")
ARTICLE_FIELDS = (
    "id", "month", "week", "day", "keyword", "title",
    "url", "cluster", "product", "links", "brief",
)
ALLOWED_HOSTS = {"fithaircare.vn", "www.fithaircare.vn"}
EXPECTED_MONTH_COUNTS = {2: 30, 3: 40, 4: 50}
WEEK_MIN, WEEK_MAX = 5, 16
DAY_MIN, DAY_MAX = 1, 7
MAX_PER_WEEK_DAY = 3
MIN_UNIQUE_KEYWORDS = 500
EXPECTED_ARTICLE_COUNT = 120
MAX_REPORTED_ERRORS = 100


def norm_text(value):
    """NFC-normalize, case-fold, strip and collapse whitespace; '' if not str."""
    if not isinstance(value, str):
        return ""
    return re.sub(r"\s+", " ", unicodedata.normalize("NFC", value).strip().casefold())


def norm_url(value):
    """Normalize a URL for duplicate/target comparison ('' if not a str)."""
    if not isinstance(value, str):
        return ""
    text = unicodedata.normalize("NFC", value.strip())
    if not re.search(r"\s", text) and "://" in text:
        parsed = urlparse(text)
        host = (parsed.hostname or "").casefold()
        path = (parsed.path or "/").rstrip("/") or "/"
        return "https://{}{}".format(host, path)
    return text.rstrip("/") or "/"


def url_path_variant(value):
    """Path-only form of a URL ('' when there is no path)."""
    if not isinstance(value, str):
        return ""
    text = value.strip()
    if "://" in text or text.startswith("//"):
        return (urlparse(text).path or "").rstrip("/") or "/"
    return text.split("?", 1)[0].split("#", 1)[0].rstrip("/") or "/"


def as_int(value):
    """Return value as int when it is an integer-like number/string, else None."""
    if isinstance(value, bool):
        return None
    if isinstance(value, int):
        return value
    if isinstance(value, float):
        return int(value) if value.is_integer() else None
    if isinstance(value, str):
        cleaned = value.strip().replace(",", "")
        if re.fullmatch(r"[+-]?\d+", cleaned):
            return int(cleaned)
    return None


def as_number(value):
    """Return value as float when numeric (allowing '$1,600' strings), else None."""
    if isinstance(value, bool):
        return None
    if isinstance(value, (int, float)):
        return float(value)
    if isinstance(value, str):
        cleaned = value.strip().lstrip("$").replace(",", "")
        try:
            return float(cleaned)
        except ValueError:
            return None
    return None


def valid_id(value):
    if isinstance(value, bool):
        return False
    if isinstance(value, int):
        return True
    return isinstance(value, str) and bool(value.strip())


def has_whitespace(text):
    return re.search(r"\s", text) is not None


def check_internal_link(value):
    """Return an error reason when value is not an internal URL, else None."""
    if not isinstance(value, str) or not value.strip():
        return "must be a non-empty URL string"
    text = value.strip()
    if has_whitespace(text):
        return "must not contain whitespace"
    parsed = urlparse(text)
    if parsed.scheme:
        if parsed.scheme.casefold() not in ("http", "https"):
            return "scheme must be http/https for an internal URL"
        if (parsed.hostname or "").casefold() not in ALLOWED_HOSTS:
            return "external host {!r}".format(parsed.hostname)
        return None
    if parsed.netloc:  # protocol-relative //host/path
        if (parsed.hostname or "").casefold() not in ALLOWED_HOSTS:
            return "external host {!r}".format(parsed.hostname)
    return None  # root-relative or relative path: internal


def check_site_https_url(value, field, ctx, errors):
    """Require an absolute https URL on fithaircare.vn."""
    if not isinstance(value, str) or not value.strip():
        errors.append("{}: {} must be a non-empty absolute https URL string".format(ctx, field))
        return
    text = value.strip()
    parsed = urlparse(text)
    if (
        has_whitespace(text)
        or parsed.scheme.casefold() != "https"
        or "://" not in text
        or (parsed.hostname or "").casefold() not in ALLOWED_HOSTS
    ):
        errors.append(
            "{}: {} must be an absolute https://fithaircare.vn URL, got {!r}".format(ctx, field, value)
        )


def require_string(row, field, ctx, errors):
    """Append an error unless row[field] is a non-empty string; return True if ok."""
    if field not in row:
        return False  # missing-field error already recorded by caller
    value = row[field]
    if not isinstance(value, str) or not norm_text(value):
        errors.append("{}: {} must be a non-empty string, got {!r}".format(ctx, field, value))
        return False
    return True


def validate_keyword_row(row, idx, errors, kw_by_norm, unique_with_metrics, id_counter):
    ctx = "keywords[{}]".format(idx)
    if not isinstance(row, dict):
        errors.append("{}: must be an object".format(ctx))
        return
    for field in KEYWORD_FIELDS:
        if field not in row:
            errors.append("{}: missing field '{}'".format(ctx, field))
    if "id" in row:
        if valid_id(row["id"]):
            id_counter[str(row["id"])] += 1
        else:
            errors.append("{}: id must be an integer or non-empty string, got {!r}".format(ctx, row["id"]))
    keyword_ok = require_string(row, "keyword", ctx, errors) if "keyword" in row else False
    require_string(row, "seed", ctx, errors)
    require_string(row, "cluster", ctx, errors)
    if "target" in row and row["target"] is not None and not isinstance(row["target"], str):
        errors.append("{}: target must be a string or null, got {!r}".format(ctx, row["target"]))

    volume_ok = False
    if "volume" in row:
        volume = as_int(row["volume"])
        if volume is None or volume < 0:
            errors.append("{}: volume must be a non-negative integer, got {!r}".format(ctx, row["volume"]))
        else:
            volume_ok = True
    for field in ("kd", "cpc"):
        if field in row and row[field] is not None:
            number = as_number(row[field])
            if number is None or number < 0:
                errors.append(
                    "{}: {} must be null or a non-negative number, got {!r}".format(ctx, field, row[field])
                )
    if keyword_ok and volume_ok:
        unique_with_metrics.add(norm_text(row["keyword"]))
        kw_by_norm.setdefault(norm_text(row["keyword"]), row)


def validate_article_row(row, idx, errors, state):
    """Validate one article row; collect cross-row state into ``state``."""
    ctx = "articles[{}]".format(idx)
    if not isinstance(row, dict):
        errors.append("{}: must be an object".format(ctx))
        return
    for field in ARTICLE_FIELDS:
        if field not in row:
            errors.append("{}: missing field '{}'".format(ctx, field))
    if "id" in row:
        if valid_id(row["id"]):
            state["id_counter"][str(row["id"])] += 1
        else:
            errors.append("{}: id must be an integer or non-empty string, got {!r}".format(ctx, row["id"]))

    if "month" in row:
        month = as_int(row["month"])
        if month is None:
            errors.append("{}: month must be an integer, got {!r}".format(ctx, row["month"]))
        else:
            state["month_counts"][month] += 1
            if month not in EXPECTED_MONTH_COUNTS:
                errors.append("{}: month must be 2, 3 or 4, got {}".format(ctx, month))
    week = day = None
    if "week" in row:
        week = as_int(row["week"])
        if week is None:
            errors.append("{}: week must be an integer, got {!r}".format(ctx, row["week"]))
        elif not WEEK_MIN <= week <= WEEK_MAX:
            errors.append("{}: week must be an absolute week {}-{}, got {}".format(ctx, WEEK_MIN, WEEK_MAX, week))
    if "day" in row:
        day = as_int(row["day"])
        if day is None:
            errors.append("{}: day must be an integer, got {!r}".format(ctx, row["day"]))
        elif not DAY_MIN <= day <= DAY_MAX:
            errors.append("{}: day must be an integer {}-{}, got {}".format(ctx, DAY_MIN, DAY_MAX, day))
    if week is not None and day is not None:
        state["slot_counts"][(week, day)] += 1

    require_string(row, "keyword", ctx, errors)
    title_ok = require_string(row, "title", ctx, errors)
    url_ok = require_string(row, "url", ctx, errors)
    require_string(row, "cluster", ctx, errors)
    require_string(row, "brief", ctx, errors)
    if title_ok:
        state["titles"].append((norm_text(row["title"]), ctx, row.get("id")))
    if url_ok:
        text = row["url"].strip()
        parsed = urlparse(text)
        if has_whitespace(text) or (
            (parsed.scheme or text.startswith("//"))
            and not (
                parsed.scheme.casefold() == "https"
                and (parsed.hostname or "").casefold() in ALLOWED_HOSTS
            )
        ):
            errors.append(
                "{}: url must be an https://fithaircare.vn URL or a site path, got {!r}".format(ctx, row["url"])
            )
        state["urls"].append((norm_url(row["url"]), ctx, row.get("id")))
    if isinstance(row.get("keyword"), str) and norm_text(row["keyword"]):
        state["main_keywords"].append((norm_text(row["keyword"]), ctx, row))
    if "product" in row:
        check_site_https_url(row["product"], "product", ctx, errors)
    if "links" in row:
        if not isinstance(row["links"], list):
            errors.append("{}: links must be an array of URL strings, got {!r}".format(ctx, row["links"]))
        else:
            for pos, link in enumerate(row["links"]):
                reason = check_internal_link(link)
                if reason:
                    errors.append("{}: links[{}] {}: {!r}".format(ctx, pos, reason, link))


def duplicates(pairs, label, errors):
    """Record each normalized value used more than once; return unique count."""
    seen = {}
    for normalized, ctx, _ident in pairs:
        seen.setdefault(normalized, []).append(ctx)
    for normalized in sorted(seen):
        places = seen[normalized]
        if len(places) > 1:
            errors.append(
                "{}: duplicate value {!r} in {} ({})".format(label, normalized, ", ".join(places), len(places))
            )
    return len(seen)


def duplicate_ids(id_counter, label, errors):
    for ident in sorted(id_counter):
        if id_counter[ident] > 1:
            errors.append("{}: duplicate id {!r} appears {} times".format(label, ident, id_counter[ident]))


def validate(data):
    """Return (errors, stats) for the parsed master JSON value."""
    errors = []
    stats = {}
    if not isinstance(data, dict):
        return ["top-level JSON must be an object with 'keywords' and 'articles' arrays"], stats
    for key in ("keywords", "articles"):
        if key not in data:
            errors.append("top-level: missing '{}' array".format(key))
        elif not isinstance(data[key], list):
            errors.append("top-level: '{}' must be an array, got {}".format(key, type(data[key]).__name__))
    if errors:
        return errors, stats

    keywords, articles = data["keywords"], data["articles"]
    stats["keyword_rows"] = len(keywords)
    stats["article_rows"] = len(articles)

    kw_by_norm = {}
    unique_with_metrics = set()
    keyword_ids = Counter()
    for idx, row in enumerate(keywords):
        validate_keyword_row(row, idx, errors, kw_by_norm, unique_with_metrics, keyword_ids)
    duplicate_ids(keyword_ids, "keywords", errors)
    stats["unique_keywords_with_metrics"] = len(unique_with_metrics)
    if len(unique_with_metrics) < MIN_UNIQUE_KEYWORDS:
        errors.append(
            "keywords: need at least {} unique normalized keywords with metrics, found {}".format(
                MIN_UNIQUE_KEYWORDS, len(unique_with_metrics)
            )
        )

    state = {
        "id_counter": Counter(),
        "month_counts": Counter(),
        "slot_counts": Counter(),
        "titles": [],
        "urls": [],
        "main_keywords": [],
    }
    for idx, row in enumerate(articles):
        validate_article_row(row, idx, errors, state)
    duplicate_ids(state["id_counter"], "articles", errors)

    if len(articles) != EXPECTED_ARTICLE_COUNT:
        errors.append(
            "articles: need exactly {} articles, found {}".format(EXPECTED_ARTICLE_COUNT, len(articles))
        )
    stats["month_counts"] = {m: state["month_counts"].get(m, 0) for m in sorted(EXPECTED_MONTH_COUNTS)}
    for month, expected in sorted(EXPECTED_MONTH_COUNTS.items()):
        found = state["month_counts"].get(month, 0)
        if found != expected:
            errors.append(
                "articles: month {} must have exactly {} articles, found {}".format(month, expected, found)
            )
    stats["unique_titles"] = duplicates(state["titles"], "titles", errors)
    stats["unique_urls"] = duplicates(state["urls"], "urls", errors)
    stats["unique_main_keywords"] = duplicates(
        [(norm, ctx, row.get("id")) for norm, ctx, row in state["main_keywords"]],
        "main keywords",
        errors,
    )
    for label, count in (
        ("titles", stats["unique_titles"]),
        ("urls", stats["unique_urls"]),
        ("main keywords", stats["unique_main_keywords"]),
    ):
        if count != EXPECTED_ARTICLE_COUNT:
            errors.append(
                "articles: need exactly {} unique {}, found {}".format(EXPECTED_ARTICLE_COUNT, label, count)
            )
    for (week, day), count in sorted(state["slot_counts"].items()):
        if count > MAX_PER_WEEK_DAY:
            errors.append(
                "articles: week {} day {} has {} articles, max is {}".format(week, day, count, MAX_PER_WEEK_DAY)
            )
    stats["max_per_week_day"] = max(state["slot_counts"].values(), default=0)

    for norm_keyword, ctx, row in state["main_keywords"]:
        keyword_row = kw_by_norm.get(norm_keyword)
        if keyword_row is None:
            errors.append("{}: main keyword {!r} is not present in keywords".format(ctx, row.get("keyword")))
            continue
        if norm_text(keyword_row.get("cluster")) != norm_text(row.get("cluster")):
            errors.append(
                "{}: cluster {!r} does not match cluster {!r} of keyword {!r}".format(
                    ctx, row.get("cluster"), keyword_row.get("cluster"), row.get("keyword")
                )
            )
        target = keyword_row.get("target")
        accepted = {
            norm_url(row.get("url")),
            norm_text(row.get("url")),
            url_path_variant(row.get("url")),
            norm_text(row.get("cluster")),
            str(row.get("id", "")).strip().casefold(),
        }
        if not isinstance(target, str) or not target.strip():
            errors.append(
                "{}: keyword {!r} has no target matching this article".format(ctx, row.get("keyword"))
            )
        elif norm_url(target) not in accepted and norm_text(target) not in accepted \
                and url_path_variant(target) not in accepted:
            errors.append(
                "{}: keyword {!r} target {!r} does not match article url {!r}".format(
                    ctx, row.get("keyword"), target, row.get("url")
                )
            )
    return errors, stats


def main(argv):
    if len(argv) != 2:
        print("usage: qa-master.py <master.json>", file=sys.stderr)
        return 2
    path = argv[1]
    try:
        with open(path, encoding="utf-8-sig") as handle:
            text = handle.read()
    except OSError as exc:
        print("error: cannot read {}: {}".format(path, exc), file=sys.stderr)
        return 1
    try:
        data = json.loads(text)
    except json.JSONDecodeError as exc:
        print("error: invalid JSON in {}: {}".format(path, exc), file=sys.stderr)
        return 1
    try:
        errors, stats = validate(data)
    except Exception as exc:  # a QA gate must fail cleanly, never traceback
        print("error: validation failed unexpectedly for {}: {}".format(path, exc), file=sys.stderr)
        return 1
    if errors:
        print("FAIL: {} validation error(s) in {}".format(len(errors), path))
        for message in errors[:MAX_REPORTED_ERRORS]:
            print("  - {}".format(message))
        if len(errors) > MAX_REPORTED_ERRORS:
            print("  ... and {} more".format(len(errors) - MAX_REPORTED_ERRORS))
        return 1
    print("PASS: {}".format(path))
    print("  keywords: {} rows, {} unique normalized with metrics".format(
        stats.get("keyword_rows", 0), stats.get("unique_keywords_with_metrics", 0)))
    print("  articles: {} (month 2={}, month 3={}, month 4={})".format(
        stats.get("article_rows", 0),
        stats.get("month_counts", {}).get(2, 0),
        stats.get("month_counts", {}).get(3, 0),
        stats.get("month_counts", {}).get(4, 0),
    ))
    print("  unique titles/urls/main keywords: {}/{}/{}".format(
        stats.get("unique_titles", 0), stats.get("unique_urls", 0), stats.get("unique_main_keywords", 0)))
    print("  max articles per (week, day): {}".format(stats.get("max_per_week_day", 0)))
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv))
