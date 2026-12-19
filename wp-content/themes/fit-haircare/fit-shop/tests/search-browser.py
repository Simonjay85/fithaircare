"""Read-only search regression. Pass a FIT storefront root URL."""
import sys
from playwright.sync_api import sync_playwright

with sync_playwright() as runtime:
    browser = runtime.chromium.launch()
    page = browser.new_page()
    page.set_default_timeout(45000)
    page.goto(sys.argv[1].rstrip("/") + "/", wait_until="domcontentloaded")
    menu = page.locator(".fit-search-toggle")
    field = menu.locator("input[type=search]")
    for width, keyword, expected in [
        (390, "dầu gội", {"FIT-AS-G", "FIT-AS-O"}),
        (1367, "dau goi", {"FIT-AS-G", "FIT-AS-O"}),
        (320, "serum", {"FIT-KT", "FIT-KT-250"}),
        (768, "FIT-KT", {"FIT-KT"}),
        (390, "khongcoketqua", set()),
    ]:
        page.set_viewport_size({"width": width, "height": 844})
        menu.locator("summary").click()
        field.fill(keyword)
        menu.locator(".fit-search-status:not(:empty)").wait_for()
        assert menu.locator(".fit-search-answers a").count() == len(expected), keyword
        box = menu.locator("form").bounding_box()
        assert box["x"] >= 0 and box["x"] + box["width"] <= width + 1
        with page.expect_navigation(wait_until="domcontentloaded"):
            if width == 390:
                menu.locator(".fit-search-form__row button").click()
            else:
                field.press("Enter")
        assert page.locator(".fit-results").count() == 1
        assert set(page.locator("main [data-sku]").evaluate_all("els => els.map(e => e.dataset.sku)")) == expected
        assert page.evaluate("document.documentElement.scrollWidth") <= width + 1
        print(width, keyword, "PASS")
    browser.close()
