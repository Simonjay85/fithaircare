#!/usr/bin/env python3
"""Render QA for the fit365-home fixture: 360/390/768/1440, overflow, keyboard, touch, reduced motion."""
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

HERE = Path(__file__).resolve().parent
FIXTURE = (HERE / "fixture.html").as_uri()
EVIDENCE = HERE / "evidence"
EVIDENCE.mkdir(parents=True, exist_ok=True)
WIDTHS = [360, 390, 768, 1440]
failures = []


def check(label, ok, detail=""):
    print(("PASS " if ok else "FAIL ") + label + ((" — " + str(detail)) if detail and not ok else ""))
    if not ok:
        failures.append(label)


with sync_playwright() as pw:
    browser = pw.chromium.launch(channel="chrome")
    for width in WIDTHS:
        ctx = browser.new_context(viewport={"width": width, "height": 900}, has_touch=True, is_mobile=width < 700)
        page = ctx.new_page()
        errors = []
        page.on("pageerror", lambda exc: errors.append(str(exc)[:160]))
        page.goto(FIXTURE, wait_until="networkidle")
        page.evaluate("document.fonts.ready")
        page.wait_for_timeout(1100)

        overflow = page.evaluate("document.documentElement.scrollWidth - document.documentElement.clientWidth")
        check(f"[{width}px] no horizontal overflow", overflow <= 1, f"overflow={overflow}px")
        check(f"[{width}px] exactly one h1", page.locator("h1").count() == 1)
        order = page.evaluate(
            "Array.from(document.querySelectorAll('[data-fixture-block]')).map(e => e.getAttribute('data-fixture-block'))"
        )
        check(f"[{width}px] dynamic block order",
              order == ["fit/hair-quiz", "fit/ritual", "fit/products", "fit/faq"], str(order))
        # Skip-link excluded: positioned off-screen until focus (theme.css .fit-skip-link:focus).
        targets = page.evaluate(
            """Array.from(document.querySelectorAll('.fit-home-header a:not(.fit-skip-link), .fit-home-header button, .fit-home-header input'))
              .filter(e => e.offsetParent !== null).map(e => Math.round(e.getBoundingClientRect().height))"""
        )
        check(f"[{width}px] header targets >= 40px", bool(targets) and min(targets) >= 40, str(targets))
        check(f"[{width}px] no page errors", not errors, "; ".join(errors))

        page.screenshot(path=str(EVIDENCE / f"fixture-{width}.png"), full_page=True)
        page.screenshot(path=str(EVIDENCE / f"fixture-{width}-hero.png"))

        if width == 390:
            page.tap("[data-fixture-nav-toggle]")
            page.wait_for_timeout(200)
            opened = page.evaluate(
                "document.getElementById('fixture-nav-list').classList.contains('is-open')"
                " && document.querySelector('[data-fixture-nav-toggle]').getAttribute('aria-expanded') === 'true'"
            )
            check("[390px] mobile nav opens on tap", bool(opened))
            page.screenshot(path=str(EVIDENCE / "fixture-390-mobile-menu.png"))
            page.keyboard.press("Escape")
            page.wait_for_timeout(150)
            closed = page.evaluate(
                "!document.getElementById('fixture-nav-list').classList.contains('is-open')"
                " && document.activeElement.hasAttribute('data-fixture-nav-toggle')"
            )
            check("[390px] Escape closes nav and refocuses toggle", bool(closed))

            body = page.locator("body")
            body.press("Tab")
            focused = page.evaluate("document.activeElement && document.activeElement.tagName")
            check("[390px] keyboard Tab reaches a control", focused in ("A", "BUTTON", "INPUT"), str(focused))
            outline = page.evaluate(
                "getComputedStyle(document.activeElement).outlineStyle"
            )
            print(f"INFO [390px] first Tab focus outline-style={outline!r} (browser default may apply)")

        ctx.close()

    # Reduced motion: transitions must collapse to none on lead-owned regions
    ctx = browser.new_context(viewport={"width": 390, "height": 900}, reduced_motion="reduce")
    page = ctx.new_page()
    page.goto(FIXTURE, wait_until="networkidle")
    duration = page.evaluate(
        "getComputedStyle(document.querySelector('.fit-home-footer a')).transitionDuration"
    )
    scroll = page.evaluate("getComputedStyle(document.documentElement).scrollBehavior")
    check("[reduced-motion] transitions disabled", duration in ("0s", "0.00001s", "0s, 0s"), duration)
    check("[reduced-motion] smooth scroll off", scroll == "auto", scroll)
    ctx.close()
    browser.close()

print(f"\n{len(failures)} failure(s)")
sys.exit(1 if failures else 0)
