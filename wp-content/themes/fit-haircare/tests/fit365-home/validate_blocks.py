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
# Palette slugs were rethemed to the oud-brown/ginger-amber scheme (slug names
# kept stable for token compatibility): deep green token = nâu trầm, cyan token = hổ phách.
check("palette fit-deep-green (oud brown) #22150b", palette.get("fit-deep-green") == "#22150b")
check("palette fit-cyan (ginger amber) #d98e2b", palette.get("fit-cyan") == "#d98e2b")
check("palette ice #eaf1f8", palette.get("fit-ice") == "#eaf1f8")
check("palette warm gold present", "fit-gold" in palette)
fonts = data.get("settings", {}).get("typography", {}).get("fontFamilies", [])
check("Be Vietnam Pro font family", any(f.get("slug") == "fit-body" and f.get("fontFace") for f in fonts))
check("contentSize 1240px", data.get("settings", {}).get("layout", {}).get("contentSize") == "1240px")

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

# Hero slider: 3 scent slides (serum/ginger/oudwood) inside .fit-hero-slider.
# Slide imagery is real theme art; controls (arrows/dots) are progressive
# enhancement injected by hero-slider.js, never static markup in the pattern.
hero_pattern = (THEME / "patterns/fit-home-hero.php").read_text(encoding="utf-8")
slide_assets = ["hero-slide-serum.webp", "hero-slide-ginger.webp", "hero-slide-oudwood.webp"]
for slide_asset in slide_assets:
    asset = THEME / "assets/images" / slide_asset
    check(f"hero slide asset copied: {slide_asset}", asset.is_file() and asset.stat().st_size > 50000)
    check(f"hero pattern uses {slide_asset}", slide_asset in hero_pattern)
check("hero slider wrapper is a labelled carousel",
      'class="wp-block-group alignfull fit-hero-slider"' in hero_pattern
      and 'aria-roledescription="carousel"' in hero_pattern
      and 'aria-label="Giới thiệu FIT Haircare"' in hero_pattern)
for mod, n in [("serum", "1"), ("ginger", "2"), ("oudwood", "3")]:
    check(f"hero slide {n}/3 fit-hero-slide--{mod} with slide aria",
          f"fit-hero-slide fit-hero-slide--{mod}" in hero_pattern
          and 'aria-roledescription="slide"' in hero_pattern
          and f'aria-label="{n} trên 3"' in hero_pattern)
check("hero slide 1 is active by default", "fit-hero-slide--serum is-active" in hero_pattern)
# One h1 total across the slider: slide 1 carries the page h1, slides 2-3 use h2.
check("hero pattern exactly one h1", hero_pattern.count("<h1") == 1, f"h1 count={hero_pattern.count('<h1')}")
check("hero slides 2+3 demoted to h2", hero_pattern.count("<h2") == 2, f"h2 count={hero_pattern.count('<h2')}")
check("hero slide 1 h1 copy", "Chăm sóc tóc thưa ở nam giới" in hero_pattern)
check("hero slide 2 copy", "Buổi sáng tươi ấm hương gừng" in hero_pattern)
check("hero slide 3 copy", "Buổi tối lắng sâu hương trầm" in hero_pattern)
check("hero slide 1 CTA to #lieu-trinh", 'href="#lieu-trinh">Tìm liệu trình →' in hero_pattern)
check("hero slide 2 CTA to #san-pham", 'href="#san-pham">Chọn hương gừng →' in hero_pattern)
check("hero slide 3 CTA to #san-pham", 'href="#san-pham">Chọn hương trầm →' in hero_pattern)
# Controls exist only as JS progressive enhancement: static arrows/dots in the
# pattern would be dead buttons without JS (see hero-slider.js header comment).
slider_js_path = THEME / "assets/js/hero-slider.js"
slider_js = slider_js_path.read_text(encoding="utf-8") if slider_js_path.is_file() else ""
check("hero slider JS present", slider_js_path.is_file())
check("hero slider JS injects prev/next arrows",
      "fit-hero-slider__arrow--prev" in slider_js and "fit-hero-slider__arrow--next" in slider_js)
check("hero slider JS injects pagination dots",
      "fit-hero-slider__dots" in slider_js and "fit-hero-slider__dot" in slider_js)
check("hero pattern has no static dead controls",
      "fit-hero-slider__arrow" not in hero_pattern and "fit-hero-slider__dot" not in hero_pattern)
check("hero slider styles exist in home.css",
      ".fit-hero-slider__arrow" in (THEME / "assets/css/home.css").read_text(encoding="utf-8")
      and ".fit-hero-slider__dot" in (THEME / "assets/css/home.css").read_text(encoding="utf-8"))
# Retired single-hero design must not creep back into the pattern.
check("hero has no retired campaign/packshot imagery",
      all(retired not in hero_pattern for retired in
          ["hero-campaign-product.webp", "hero-campaign.webp", "hero-serum-black.webp", "fit-home-hero__pack"]))
check("follicle light asset used", "follicle-light.webp" in (THEME / "patterns/fit-home-follicle.php").read_text(encoding="utf-8"))

# No hardcoded prices in lead-owned homepage files.
# fixture.html is deliberately excluded: it embeds REAL markup rendered by the
# fit-shop/fit-interactions module harnesses, where prices are legitimate
# module-owned sample data — the lead-owned regions of the fixture are copies
# of the pattern/part files already scanned here.
price_re = re.compile(r"\d{1,3}(?:[.,]\d{3})+\s*(?:đ|₫|VND)", re.IGNORECASE)
lead_files = ["theme.json", "templates/front-page.html", "parts/header.html", "parts/footer.html",
              "patterns/fit-home-hero.php", "patterns/fit-home-follicle.php", "assets/css/home.css"]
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
check("hero-slider.js enqueued on front page", "fit-hero-slider" in functions and "assets/js/hero-slider.js" in functions)
check("pattern category registered", "register_block_pattern_category" in functions and "'fit-home'" in functions)
check("classic header account link", "fit_account_url()" in (THEME / "template-parts/site-header.php").read_text(encoding="utf-8"))

print(f"\n{len(failures)} failure(s)")
sys.exit(1 if failures else 0)
