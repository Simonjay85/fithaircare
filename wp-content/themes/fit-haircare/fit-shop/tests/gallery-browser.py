"""Read-only Playwright regression check. Run with the storefront base URL."""
import sys
from playwright.sync_api import sync_playwright

with sync_playwright() as playwright:
    browser = playwright.chromium.launch()
    page = browser.new_page()
    page.goto(sys.argv[1].rstrip("/") + "/cua-hang/", wait_until="domcontentloaded")
    cards = page.locator(".fit-edition-card").evaluate_all(
        "els => els.map(e => [e.dataset.sku, e.querySelector('a').href])"
    )
    assert len(set(sku for sku, _ in cards)) == 10
    for sku, url in cards:
        page.goto(url, wait_until="domcontentloaded")
        stage = page.locator("[data-fit-shop-zoom]")
        thumbs = page.locator("[data-fit-shop-thumb]")
        assert thumbs.count() == 10, sku
        assert len(set(thumbs.evaluate_all("els => els.map(e=>e.dataset.fitShopFullSrc)"))) == 10, sku
        assert sku in page.locator("[data-fit-shop-sku]").inner_text()
        # Switching the comparison preview must not switch the cart SKU.
        tabs = page.locator(".fit-decide-controls button")
        assert tabs.count() == (2 if sku.startswith("FIT-KT") else 4)
        selected = page.locator(".fit-decide-controls [aria-selected=true]").get_attribute("id")
        target = page.locator(".fs-pdp__cart form.cart").get_attribute("action")
        for tab in tabs.all():
            tab.click()
            assert page.locator("#" + tab.get_attribute("aria-controls")).is_visible()
            assert page.locator(".fit-choice:visible").count() == 1
            assert page.locator(".fs-pdp__cart form.cart").get_attribute("action") == target
        page.locator("#" + selected).click()
        if sku.endswith(("-O", "-G")):
            for item in page.locator(".fs-pdp__related [data-sku]").all():
                other = item.get_attribute("data-sku")
                assert other.startswith("FIT-KT") or other.endswith(sku[-2:]), (sku, other)
        for width in (390, 1440):
            page.set_viewport_size({"width": width, "height": 860})
            assert page.evaluate("document.documentElement.scrollWidth") <= width + 1
            frame = stage.bounding_box()
            assert abs(frame["width"] - frame["height"]) < 1
            bounds = [thumb.bounding_box() for thumb in thumbs.all()]
            assert max(abs(box["width"] - box["height"]) for box in bounds) < 1
            assert max(box["width"] for box in bounds) - min(box["width"] for box in bounds) < 1
            if width > 900:
                assert max(box["x"] + box["width"] for box in bounds) < frame["x"]
            else:
                assert min(box["y"] for box in bounds) >= frame["y"] + frame["height"]
            for index, thumb in enumerate(thumbs.all(), 1):
                thumb.click()
                page.locator(".fs-pdp__photo-img").evaluate("e => e.decode()")
                assert page.locator(".fs-pdp__photo-img").evaluate("e => getComputedStyle(e).objectFit") == "contain"
                assert thumb.locator("img").evaluate("e => getComputedStyle(e).objectFit") == "contain"
                assert thumb.get_attribute("aria-pressed") == "true"
                assert page.locator(".fs-gallery-nav [data-gallery-count]").inner_text() == f"{index} / 10"
                stage.click()
                full = page.locator("[data-fit-shop-zoom-img]")
                full.evaluate("e => e.decode()")
                assert full.get_attribute("src") == thumb.get_attribute("data-fit-shop-full-src")
                page.keyboard.press("Escape")
            thumbs.first.click()
            print(sku, width, thumbs.count(), "OK", flush=True)
    browser.close()
