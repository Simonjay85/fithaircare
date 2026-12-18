#!/usr/bin/env python3
"""Static validation for the fit365-home block homepage (lead-owned files)."""
import json
import re
import sys
from pathlib import Path

THEME = Path(__file__).resolve().parents[2]
failures = []


def check(label, ok, detail=""):
    print(("PASS " if ok else "FAIL ") + label + ((" — " + detail) if detail and not ok else ""))
    if not ok:
        failures.append(label)


def delimiters_balanced(path):
    text = path.read_text(encoding="utf-8")
    tokens = re.findall(r"<!--\s*(/?)wp:([a-z0-9-]+)([^>]*?)(/?)\s*-->", text)
    stack = []
    for close, name, _attrs, selfclose in tokens:
        if close:
            if not stack or stack.pop() != name:
                return False
        elif not selfclose:
            stack.append(name)
    return not stack


# theme.json
theme_json_path = THEME / "theme.json"
try:
    data = json.loads(theme_json_path.read_text(encoding="utf-8"))
    parse_ok = True
except Exception as exc:  # noqa: BLE001
    data, parse_ok = {}, False
    print("theme.json parse error:", exc)
check("theme.json parses", parse_ok)
palette = {p["slug"]: p["color"].lower() for p in data.get("settings", {}).get("color", {}).get("palette", [])}
check("palette deep emerald #082b25", palette.get("fit-deep-green") == "#082b25")
check("palette champagne #d7c49e", palette.get("fit-cyan") == "#d7c49e")
check("palette science ice #e2ebf0", palette.get("fit-ice") == "#e2ebf0")
check("palette warm gold present", "fit-gold" in palette)
fonts = data.get("settings", {}).get("typography", {}).get("fontFamilies", [])
check("Be Vietnam Pro font family", any(f.get("slug") == "fit-body" and f.get("fontFace") for f in fonts))
check("contentSize 760px", data.get("settings", {}).get("layout", {}).get("contentSize") == "760px")
check("wideSize 1320px", data.get("settings", {}).get("layout", {}).get("wideSize") == "1320px")

# Block delimiter balance
for rel in ["templates/front-page.html", "parts/header.html", "parts/footer.html"]:
    check(f"delimiters balanced: {rel}", delimiters_balanced(THEME / rel))

# Reference sequence in the home template
template = (THEME / "templates/front-page.html").read_text(encoding="utf-8")
order_tokens = ["fit-haircare/home-hero", "fit/hair-quiz", "fit-haircare/home-follicle", "fit/ritual", "fit/products", "fit/faq"]
positions = [template.find(t) for t in order_tokens]
check("home sequence hero>quiz>follicle>ritual>products>faq",
      all(p >= 0 for p in positions) and positions == sorted(positions), str(positions))
check("template uses header+footer parts", 'wp:template-part {"slug":"header"' in template and 'wp:template-part {"slug":"footer"' in template)
check("quiz anchor #lieu-trinh wrapper", '"anchor":"lieu-trinh"' in template)
check("ritual anchor #quy-trinh wrapper", '"anchor":"quy-trinh"' in template)

# Pattern files: slugs referenced by the template exist with matching Slug headers
for rel, slug in [("patterns/fit-home-hero.php", "fit-haircare/home-hero"),
                  ("patterns/fit-home-follicle.php", "fit-haircare/home-follicle")]:
    text = (THEME / rel).read_text(encoding="utf-8")
    check(f"pattern slug header: {rel}", f"Slug: {slug}" in text)
    check(f"pattern content returned: {rel}", "return sprintf" in text and "<!-- wp:" in text)

# Hero imagery is a real theme asset (bottle baked into the campaign background)
check("hero campaign asset copied", (THEME / "assets/images/hero-campaign-product.webp").stat().st_size > 50000)
hero_pattern = (THEME / "patterns/fit-home-hero.php").read_text(encoding="utf-8")
check("hero uses baked-bottle campaign background", "hero-campaign-product.webp" in hero_pattern)
check("hero has no separate packshot figure", "fit-home-hero__pack" not in hero_pattern and "hero-serum-black.webp" not in hero_pattern)
check("follicle science asset used", "follicle-science.webp" in (THEME / "patterns/fit-home-follicle.php").read_text(encoding="utf-8"))

# No hardcoded prices in lead-owned homepage files
price_re = re.compile(r"\d{1,3}(?:[.,]\d{3})+\s*(?:đ|₫|VND)", re.IGNORECASE)
lead_files = ["theme.json", "templates/front-page.html", "parts/header.html", "parts/footer.html",
              "patterns/fit-home-hero.php", "patterns/fit-home-follicle.php", "assets/css/home.css",
              "tests/fit365-home/fixture.html"]
offenders = [rel for rel in lead_files if price_re.search((THEME / rel).read_text(encoding="utf-8"))]
check("no hardcoded VND prices in lead files", not offenders, ", ".join(offenders))

# Guarded module requires in functions.php
functions = (THEME / "functions.php").read_text(encoding="utf-8")
for module_path in ["inc/fit-interactions/bootstrap.php", "fit-pages/bootstrap.php", "fit-shop/bootstrap.php"]:
    needle = f"'{module_path}'" in functions and "file_exists" in functions
    check(f"guarded require: {module_path}", needle)
check("patterns registered explicitly", "register_block_pattern(" in functions and "fit-haircare/home-hero" in functions)
check("contact bindings source registered", "register_block_bindings_source" in functions and "fit/contact-details" in functions)
header_part = (THEME / "parts/header.html").read_text(encoding="utf-8")
check("header cart contract (data-fit-open-cart + count)", 'data-fit-open-cart' in header_part and 'fit-cart-count' in header_part)
check("footer contacts bound dynamically", 'fit/contact-details' in (THEME / "parts/footer.html").read_text(encoding="utf-8"))
check("home.css enqueued on front page", "fit-haircare-home" in functions and "assets/css/home.css" in functions)
check("pattern category registered", "register_block_pattern_category" in functions and "'fit-home'" in functions)
check("classic header account link", "fit_account_url()" in (THEME / "template-parts/site-header.php").read_text(encoding="utf-8"))

print(f"\n{len(failures)} failure(s)")
sys.exit(1 if failures else 0)
