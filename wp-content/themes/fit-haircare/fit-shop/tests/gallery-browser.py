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
        for width in (390, 1440):
            page.set_viewport_size({"width": width, "height": 860})
            assert page.evaluate("document.documentElement.scrollWidth") <= width + 1
            for index, thumb in enumerate(thumbs.all(), 1):
                thumb.click()
                page.locator(".fs-pdp__photo-img").evaluate("e => e.decode()")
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
