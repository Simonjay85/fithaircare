#!/usr/bin/env python3
"""Offline regression tests for tools/qa-seo.py."""

from __future__ import annotations

import json
import shutil
import subprocess
import sys
import tempfile
import unittest
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]
SCRIPT = ROOT / "tools" / "qa-seo.py"
FIXTURES = ROOT / "docs" / "seo" / "fixtures"
MANIFEST = FIXTURES / "manifest.json"


class SeoVerificationTests(unittest.TestCase):
    def run_check(self, html_dir: Path, manifest: Path = MANIFEST) -> subprocess.CompletedProcess[str]:
        return subprocess.run(
            [sys.executable, str(SCRIPT), "--html-dir", str(html_dir), "--manifest", str(manifest)],
            cwd=ROOT,
            capture_output=True,
            text=True,
            check=False,
        )

    def mutable_fixtures(self, edit_file: str, transform):
        temp = tempfile.TemporaryDirectory()
        self.addCleanup(temp.cleanup)
        copied = Path(temp.name) / "fixtures"
        shutil.copytree(FIXTURES, copied)
        target = copied / edit_file
        target.write_text(transform(target.read_text(encoding="utf-8")), encoding="utf-8")
        return copied, copied / "manifest.json"

    def test_offline_fixture_set_passes(self) -> None:
        result = self.run_check(FIXTURES)
        self.assertEqual(result.returncode, 0, result.stdout + result.stderr)
        self.assertIn("3 trang", result.stdout)

    def test_missing_canonical_fails(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "home.html", lambda html: html.replace('<link rel="canonical" href="https://fithaircare.example/">', "", 1)
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("canonical", result.stdout)

    def test_duplicate_canonical_fails(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "home.html",
            lambda html: html.replace(
                '<link rel="canonical" href="https://fithaircare.example/">',
                '<link rel="canonical" href="https://fithaircare.example/"><link rel="canonical" href="https://wrong.example/">',
                1,
            ),
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("đúng 1 canonical", result.stdout)

    def test_canonical_mismatch_fails(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "home.html",
            lambda html: html.replace("https://fithaircare.example/", "https://wrong.example/", 1),
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("không khớp manifest", result.stdout)

    def test_invalid_numeric_literals(self):
        for literal in ("NaN", "Infinity", "-Infinity"):
            with self.subTest(literal=literal):
                folder, manifest = self.mutable_fixtures("product.html", lambda html: html.replace('"Fixture product"', literal))
                result = self.run_check(folder, manifest)
                self.assertEqual(result.returncode, 1)
                self.assertIn("sai JSON", result.stdout)

    def test_unrelated_context_hosts(self):
        for url in ("https://schema.org.example.invalid", "https://example.invalid/schema.org", "https://schema.org@invalid.net"):
            with self.subTest(url=url):
                folder, manifest = self.mutable_fixtures("product.html", lambda html: html.replace("https://schema.org", url))
                result = self.run_check(folder, manifest)
                self.assertEqual(result.returncode, 1)
                self.assertIn("thiếu @context", result.stdout)

    def test_malformed_json_ld_fails(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "product.html", lambda html: html.replace('"name": "Fixture product"', '"name": ', 1)
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("JSON-LD #1 sai JSON", result.stdout)

    def test_expected_schema_type_must_exist(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "product.html", lambda html: html.replace('"@type": "Product"', '"@type": "Thing"', 1)
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("thiếu schema @type", result.stdout)

    def test_indexability_must_match_noindex_directive(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "home.html",
            lambda html: html.replace(
                '<meta name="description" content="Fixture home page">',
                '<meta name="description" content="Fixture home page"><meta name="robots" content="noindex">',
                1,
            ),
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("đánh dấu indexable", result.stdout)

    def test_excluded_page_requires_noindex_directive(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "cart.html", lambda html: html.replace('<meta name="robots" content="noindex, follow">', "", 1)
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("thiếu noindex/none", result.stdout)

    def test_viewport_without_device_width_fails(self) -> None:
        html_dir, manifest = self.mutable_fixtures(
            "home.html", lambda html: html.replace("width=device-width", "width=1024", 1)
        )
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("width=device-width", result.stdout)

    def test_unlisted_html_fails_coverage(self) -> None:
        html_dir, manifest = self.mutable_fixtures("home.html", lambda html: html)
        (html_dir / "extra.html").write_text("<!doctype html><html></html>", encoding="utf-8")
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("chưa được khai báo trong manifest", result.stdout)

    def test_manifest_requires_explicit_expectations(self) -> None:
        html_dir, manifest = self.mutable_fixtures("home.html", lambda html: html)
        data = json.loads(manifest.read_text(encoding="utf-8"))
        del data["pages"][0]["indexable"]
        manifest.write_text(json.dumps(data), encoding="utf-8")
        result = self.run_check(html_dir, manifest)
        self.assertEqual(result.returncode, 1)
        self.assertIn("indexable", result.stdout)


if __name__ == "__main__":
    unittest.main(verbosity=2)
