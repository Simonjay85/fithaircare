"""Check a WordPress journal without assuming a fixed number of posts."""
import sys
from urllib.parse import urljoin, urlparse
from playwright.sync_api import sync_playwright

with sync_playwright() as engine:
    browser = engine.chromium.launch()
    page = browser.new_page()
    target = urljoin(sys.argv[1], '/kien-thuc/')
    visited, articles = set(), set()
    while target:
        assert target not in visited and len(visited) < 100
        assert urlparse(target).netloc == urlparse(sys.argv[1]).netloc
        visited.add(target)
        assert page.goto(target, wait_until="domcontentloaded").ok
        assert page.locator("main.fit-journal-index h1").count() == 1
        links = page.locator("main article h2 a").evaluate_all("els => els.map(e => e.href)")
        assert links and len(set(links)) == len(links) and articles.isdisjoint(links), target
        articles.update(links)
        for width in (390, 768, 1440):
            page.set_viewport_size({"width": width, "height": 840})
            assert page.evaluate("document.documentElement.scrollWidth") <= width + 1
        nxt = page.locator(".journal-pages a.next")
        target = nxt.evaluate("e => e.href") if nxt.count() else None
    print(len(visited), "pages,", len(articles), "distinct posts")
    browser.close()
