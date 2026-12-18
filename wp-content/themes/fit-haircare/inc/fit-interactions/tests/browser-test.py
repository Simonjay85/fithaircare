#!/usr/bin/env python3
"""Browser tests for FIT Interactions blocks against the isolated fixture.

Keyboard-only quiz branches (trio / serum / duo), validation, back/reset,
ritual APG tabs, FAQ accordion, touch taps, overflow at 360/390/768/1440,
reduced motion, and a no-tracking network assertion.

Run: python3 tests/browser-test.py   (exit 0 = all pass)
Starts its own `php -S` server on 127.0.0.1:8137 and always stops it.
"""
import subprocess
import sys
import time
import urllib.request
from pathlib import Path

from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parents[6]
URL = "http://127.0.0.1:8137/wp-content/themes/fit-haircare/inc/fit-interactions/tests/fixture.php"
SHOTS = Path(__file__).resolve().parent / "screenshots"
PORT = 8137

results = []


def check(name, ok, detail=""):
    results.append((name, bool(ok), detail))
    print(("PASS  " if ok else "FAIL  ") + name + (f"  [{detail}]" if detail else ""))


def wait_server(proc):
    deadline = time.time() + 15
    while time.time() < deadline:
        if proc.poll() is not None:
            raise RuntimeError(f"php server exited early with code {proc.returncode}")
        try:
            with urllib.request.urlopen(URL, timeout=2) as resp:
                if resp.status == 200:
                    return
        except Exception:
            time.sleep(0.3)
    raise RuntimeError("fixture server did not come up")


def focused(page):
    return page.evaluate(
        """() => { const a = document.activeElement; if (!a) return {};
          return { tag: a.tagName, name: a.getAttribute('name') || '', type: a.getAttribute('type') || '',
                   quizNext: a.hasAttribute('data-fit-quiz-next'), quizBack: a.hasAttribute('data-fit-quiz-back'),
                   quizReset: a.hasAttribute('data-fit-quiz-reset'),
                   ritualTab: a.getAttribute('data-fit-ritual-tab') || '',
                   faqBtn: a.classList.contains('fitx-faq__button') }; }"""
    )


def tab_until(page, js_predicate, max_tabs=80):
    for _ in range(max_tabs):
        if page.evaluate(js_predicate):
            return True
        page.keyboard.press("Tab")
    return page.evaluate(js_predicate)


def select_radio_index(page, index):
    """Check the radio at `index` in the focused group using arrow keys only."""
    if index == 0:
        page.keyboard.press("ArrowDown")
        page.keyboard.press("ArrowUp")
    else:
        for _ in range(index):
            page.keyboard.press("ArrowDown")


def quiz_state(page):
    return page.evaluate(
        """() => { const root = document.querySelector('[data-fitx-quiz]');
          const step = root.querySelector('[data-fit-quiz-step]:not([hidden])');
          const result = root.querySelector('[data-fit-quiz-result]');
          const next = root.querySelector('[data-fit-quiz-next]');
          const alerts = root.querySelector('[data-fit-quiz-alert]');
          const outcomes = {};
          root.querySelectorAll('[data-fit-quiz-result-for]').forEach(o => {
            outcomes[o.getAttribute('data-fit-quiz-result-for')] = !o.hidden; });
          const checked = {};
          root.querySelectorAll('input[type="radio"]:checked').forEach(i => {
            checked[i.name.split('-').pop()] = i.value; });
          return { step: step ? step.getAttribute('data-fit-quiz-step') : null,
                   resultVisible: !!result && !result.hidden,
                   nextDisabled: next.disabled, nextHidden: next.hidden,
                   alertVisible: !!alerts && !alerts.hidden,
                   alertText: alerts ? alerts.textContent : '',
                   outcomes, checked,
                   note: (root.querySelector('[data-fit-quiz-note]') || {}).textContent || '',
                   label: (root.querySelector('[data-fit-quiz-step-label]') || {}).textContent || '' }; }"""
    )


def drive_branch(page, loc_idx, sev_idx, scalp_idx, label):
    """Keyboard-drive one full quiz branch. Assumes step-1 first radio is focused."""
    select_radio_index(page, loc_idx)
    ok = tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-next')")
    check(f"{label}: Tab reaches Tiếp tục (step 1)", ok)
    check(f"{label}: Tiếp tục enabled after selection", not quiz_state(page)["nextDisabled"])
    page.keyboard.press("Enter")
    page.wait_for_function(
        "() => { const a = document.activeElement; return a && (a.getAttribute('name')||'').endsWith('-sev'); }",
        timeout=5000,
    )
    check(f"{label}: step 2 visible + focus moved", quiz_state(page)["step"] == "2")
    select_radio_index(page, sev_idx)
    ok = tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-next')")
    check(f"{label}: Tab reaches Tiếp tục (step 2)", ok)
    page.keyboard.press("Enter")
    page.wait_for_function(
        "() => { const a = document.activeElement; return a && (a.getAttribute('name')||'').endsWith('-scalp'); }",
        timeout=5000,
    )
    check(f"{label}: step 3 visible + focus moved", quiz_state(page)["step"] == "3")
    select_radio_index(page, scalp_idx)
    ok = tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-next')")
    check(f"{label}: Tab reaches Xem lộ trình (step 3)", ok)
    page.keyboard.press("Enter")
    page.wait_for_function(
        "() => { const r = document.querySelector('[data-fit-quiz-result]'); return r && !r.hidden; }",
        timeout=5000,
    )
    st = quiz_state(page)
    check(f"{label}: result visible", st["resultVisible"], f"checked={st['checked']}")
    return st


def press_reset(page, label):
    ok = tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-reset')")
    check(f"{label}: Tab reaches Làm lại từ đầu", ok)
    page.keyboard.press("Space")
    page.wait_for_function(
        "() => { const a = document.activeElement; return a && (a.getAttribute('name')||'').endsWith('-loc'); }",
        timeout=5000,
    )
    st = quiz_state(page)
    check(f"{label}: reset returns to step 1, cleared + disabled",
          st["step"] == "1" and not st["checked"] and st["nextDisabled"])


def overflow_ok(page):
    return page.evaluate(
        "() => document.documentElement.scrollWidth <= window.innerWidth + 1 && document.body.scrollWidth <= window.innerWidth + 1"
    )


def main():
    SHOTS.mkdir(parents=True, exist_ok=True)
    proc = subprocess.Popen(
        ["php", "-S", f"127.0.0.1:{PORT}", "-t", str(ROOT)],
        stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL,
    )
    requests_log = []
    try:
        wait_server(proc)
        with sync_playwright() as pw:
            browser = pw.chromium.launch()

            # ---- Overflow + screenshots at the four widths (initial state) ----
            for width, height in [(360, 740), (390, 844), (768, 1024), (1440, 900)]:
                ctx = browser.new_context(viewport={"width": width, "height": height})
                page = ctx.new_page()
                page.on("request", lambda r: requests_log.append(r.url))
                page.goto(URL, wait_until="networkidle")
                check(f"overflow@{width}px initial", overflow_ok(page))
                page.screenshot(path=str(SHOTS / f"fixture-{width}.png"), full_page=True)
                ctx.close()

            # ---- Desktop keyboard: validation, back, all three branches ----
            ctx = browser.new_context(viewport={"width": 1440, "height": 900})
            page = ctx.new_page()
            page.on("request", lambda r: requests_log.append(r.url))
            page.goto(URL, wait_until="networkidle")

            # Visible images actually load (real assets, not placeholders).
            # Hidden ritual panels lazy-load only when their tab is selected;
            # those are asserted per-panel in the ritual keyboard section.
            page.evaluate("window.scrollTo(0, document.body.scrollHeight)")
            try:
                page.wait_for_function("() => Array.from(document.querySelectorAll('.fitx img')).filter(i => !i.closest('[hidden]')).every(i => i.complete && i.naturalWidth > 0)", timeout=10000)
                imgs_ok = True
            except Exception:
                imgs_ok = False
            page.evaluate("window.scrollTo(0, 0)")
            imgs = page.evaluate("""() => Array.from(document.querySelectorAll('.fitx img')).filter(i => !i.closest('[hidden]')).map(i => i.complete && i.naturalWidth > 0)""")
            # Visible on load: 3 quiz scalp photos (step 1) + the default (serum)
            # ritual panel photo. Hidden ritual panels are excluded above and
            # asserted per-panel below. (Was len==2, which never matched: the
            # pre-redesign fixture had only the 1 visible ritual photo.)
            check("visible block images load", imgs_ok and len(imgs) == 4 and all(imgs), f"{sum(imgs)}/{len(imgs)}")

            # Ritual defaults to Dưỡng (serum) on fresh load.
            ritual = page.evaluate("""() => {
              const tabs = Array.from(document.querySelectorAll('[data-fit-ritual-tab]'));
              const sel = tabs.find(t => t.getAttribute('aria-selected') === 'true');
              const panels = Array.from(document.querySelectorAll('[data-fit-ritual-panel]'));
              return { sel: sel ? sel.getAttribute('data-fit-ritual-tab') : null,
                       visible: panels.filter(p => !p.hidden).map(p => p.getAttribute('data-fit-ritual-panel')) }; }""")
            check("ritual defaults to Dưỡng panel", ritual["sel"] == "serum" and ritual["visible"] == ["serum"], str(ritual))

            # Keyboard entry into the quiz: Tab until a step-1 radio is focused.
            ok = tab_until(page, "() => { const a = document.activeElement; return a && a.type === 'radio' && (a.getAttribute('name')||'').endsWith('-loc'); }")
            check("keyboard Tab reaches quiz step 1 radio", ok)
            st = quiz_state(page)
            check("Tiếp tục disabled before any selection (validation)", st["nextDisabled"] and st["step"] == "1")

            # Validation guard: force-enable then click -> role=alert guidance.
            page.evaluate("() => { document.querySelector('[data-fit-quiz-next]').removeAttribute('disabled'); }")
            page.locator("[data-fit-quiz-next]").click()
            page.wait_for_function("() => { const a = document.querySelector('[data-fit-quiz-alert]'); return a && !a.hidden; }", timeout=5000)
            st = quiz_state(page)
            check("validation alert shown when advancing without a choice",
                  st["alertVisible"] and "chọn một mục" in st["alertText"], st["alertText"])
            page.evaluate("() => { document.querySelector('[data-fit-quiz-next]').disabled = true; }")

            # Back navigation keeps the previous answer.
            select_radio_index(page, 1)  # crown
            tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-next')")
            page.keyboard.press("Enter")
            page.wait_for_function("() => (document.activeElement.getAttribute('name')||'').endsWith('-sev')", timeout=5000)
            select_radio_index(page, 1)  # noticeable
            ok = tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-back')")
            check("keyboard Tab reaches Quay lại at step 2", ok)
            page.keyboard.press("Space")
            page.wait_for_function("() => { const s = document.querySelector('[data-fit-quiz-step=\"1\"]'); return s && !s.hidden; }", timeout=5000)
            st = quiz_state(page)
            check("Quay lại returns to step 1 keeping crown answer",
                  st["step"] == "1" and st["checked"].get("loc") == "crown" and not st["nextDisabled"], str(st["checked"]))
            # Focus is on step-1 first radio after showStep; move back to crown.
            select_radio_index(page, 1)

            # Finish branch A: crown + noticeable + oily -> trio (score 3).
            tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-next')")
            page.keyboard.press("Enter")
            page.wait_for_function("() => (document.activeElement.getAttribute('name')||'').endsWith('-sev')", timeout=5000)
            select_radio_index(page, 1)  # noticeable (sev may retain value; re-select to be sure)
            tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-next')")
            page.keyboard.press("Enter")
            page.wait_for_function("() => (document.activeElement.getAttribute('name')||'').endsWith('-scalp')", timeout=5000)
            select_radio_index(page, 0)  # oily
            tab_until(page, "() => document.activeElement.hasAttribute('data-fit-quiz-next')")
            page.keyboard.press("Enter")
            page.wait_for_function("() => { const r = document.querySelector('[data-fit-quiz-result]'); return r && !r.hidden; }", timeout=5000)
            st = quiz_state(page)
            check("branch trio: crown+noticeable+oily -> trio outcome only",
                  st["outcomes"] == {"duo": False, "serum": False, "trio": True}, str(st["outcomes"]))
            check("branch trio: personalized note mentions đỉnh đầu", "đỉnh đầu" in st["note"], st["note"])
            href = page.evaluate("() => document.querySelector('[data-fit-quiz-result-for=\"trio\"] a.fitx-btn').getAttribute('href')")
            check("branch trio: CTA links to real trio product", "/san-pham/bo-ba-cham-soc-toc-fit/" in href, href)
            focus_h3 = page.evaluate("() => document.activeElement && document.activeElement.tagName")
            check("result moves focus to outcome heading", focus_h3 == "H3", str(focus_h3))
            page.locator("[data-fitx-quiz]").screenshot(path=str(SHOTS / "quiz-result-1440.png"))
            check("overflow@1440px at result", overflow_ok(page))

            # Branch B (duo): forehead + mild + normal.
            press_reset(page, "branch trio")
            st = drive_branch(page, 0, 0, 2, "branch duo")
            check("branch duo: outcome only", st["outcomes"] == {"duo": True, "serum": False, "trio": False}, str(st["outcomes"]))
            href = page.evaluate("() => document.querySelector('[data-fit-quiz-result-for=\"duo\"] a.fitx-btn').getAttribute('href')")
            check("branch duo: CTA links to duo product", "/san-pham/bo-doi-gioi-xa-fit/" in href, href)

            # Branch C (serum): forehead + noticeable + dry.
            press_reset(page, "branch duo")
            st = drive_branch(page, 0, 1, 1, "branch serum")
            check("branch serum: outcome only", st["outcomes"] == {"duo": False, "serum": True, "trio": False}, str(st["outcomes"]))
            check("branch serum: dry-scalp tip is distinct", "khô" in page.evaluate("() => document.querySelector('[data-fit-quiz-scalp-tip]').textContent"))
            href = page.evaluate("() => document.querySelector('[data-fit-quiz-result-for=\"serum\"] a.fitx-btn').getAttribute('href')")
            check("branch serum: CTA links to serum product", "/san-pham/fit-keep-thick/" in href, href)
            press_reset(page, "branch serum")

            # ---- Ritual tabs by keyboard (APG arrows/Home/End) ----
            page.locator("[data-fit-ritual]").scroll_into_view_if_needed()
            tab_until(page, "() => (document.activeElement.getAttribute('data-fit-ritual-tab')||'') === 'serum'")
            check("keyboard Tab reaches selected Dưỡng tab", focused(page)["ritualTab"] == "serum")
            page.keyboard.press("ArrowLeft")
            check("ArrowLeft selects Xả + focuses it", focused(page)["ritualTab"] == "conditioner")
            page.wait_for_function("() => { const i = document.querySelector('[data-fit-ritual-panel=\"conditioner\"] img'); return i.complete && i.naturalWidth > 0; }", timeout=10000)
            check("Xả panel image loads when shown", True)
            vis = page.evaluate("() => Array.from(document.querySelectorAll('[data-fit-ritual-panel]')).filter(p => !p.hidden).map(p => p.getAttribute('data-fit-ritual-panel'))")
            check("Xả panel visible after ArrowLeft", vis == ["conditioner"], str(vis))
            page.keyboard.press("Home")
            check("Home selects Gội", focused(page)["ritualTab"] == "shampoo")
            page.keyboard.press("End")
            check("End selects Dưỡng", focused(page)["ritualTab"] == "serum")
            page.keyboard.press("ArrowRight")
            check("ArrowRight wraps Dưỡng -> Gội", focused(page)["ritualTab"] == "shampoo")
            page.wait_for_function("() => { const i = document.querySelector('[data-fit-ritual-panel=\"shampoo\"] img'); return i.complete && i.naturalWidth > 0; }", timeout=10000)
            check("Gội panel image loads when shown", True)
            guide_href = page.evaluate("() => document.querySelector('[data-fit-ritual-panel=\"shampoo\"] .fitx-ritual__guide-link').getAttribute('href')")
            check("ritual guide link points to shampoo product", "/san-pham/active-shampoo/" in guide_href, guide_href)
            page.locator("[data-fit-ritual]").screenshot(path=str(SHOTS / "ritual-keyboard-1440.png"))

            # ---- FAQ accordion by keyboard ----
            page.locator("[data-fit-faq]").scroll_into_view_if_needed()
            ok = tab_until(page, "() => document.activeElement.classList.contains('fitx-faq__button')")
            check("keyboard Tab reaches first FAQ header", ok)
            page.keyboard.press("Space")
            faq1 = page.evaluate("""() => { const b = document.querySelectorAll('.fitx-faq__button')[0];
              const p = document.getElementById(b.getAttribute('aria-controls'));
              return { expanded: b.getAttribute('aria-expanded'), hidden: p.hidden }; }""")
            check("Space opens first FAQ panel", faq1 == {"expanded": "true", "hidden": False}, str(faq1))
            page.keyboard.press("ArrowDown")
            check("ArrowDown moves focus to next FAQ header", page.evaluate("() => document.activeElement === document.querySelectorAll('.fitx-faq__button')[1]"))
            page.keyboard.press("Enter")
            faq2 = page.evaluate("""() => Array.from(document.querySelectorAll('.fitx-faq__button')).map(b => b.getAttribute('aria-expanded'))""")
            check("Enter opens second and closes first (single-open)", faq2 == ["false", "true", "false"], str(faq2))
            ctx.close()

            # ---- Touch at 390px: quiz + ritual + FAQ by tap ----
            ctx = browser.new_context(viewport={"width": 390, "height": 844}, has_touch=True, is_mobile=True)
            page = ctx.new_page()
            page.on("request", lambda r: requests_log.append(r.url))
            page.goto(URL, wait_until="networkidle")
            page.locator("[data-fitx-quiz]").scroll_into_view_if_needed()
            page.locator('.fitx-opt:has(input[value="all"])').tap()
            check("touch tap selects 'Toàn đầu'", quiz_state(page)["checked"].get("loc") == "all")
            page.locator("[data-fit-quiz-next]").tap()
            page.wait_for_function("() => { const s = document.querySelector('[data-fit-quiz-step=\"2\"]'); return s && !s.hidden; }", timeout=5000)
            page.locator('.fitx-opt:has(input[value="mild"])').tap()
            page.locator("[data-fit-quiz-next]").tap()
            page.wait_for_function("() => { const s = document.querySelector('[data-fit-quiz-step=\"3\"]'); return s && !s.hidden; }", timeout=5000)
            page.locator('.fitx-opt:has(input[value="normal"])').tap()
            page.locator("[data-fit-quiz-next]").tap()
            page.wait_for_function("() => { const r = document.querySelector('[data-fit-quiz-result]'); return r && !r.hidden; }", timeout=5000)
            st = quiz_state(page)
            check("touch branch all+mild+normal -> serum", st["outcomes"] == {"duo": False, "serum": True, "trio": False}, str(st["outcomes"]))
            check("overflow@390px at result", overflow_ok(page))
            page.locator("[data-fitx-quiz]").screenshot(path=str(SHOTS / "quiz-result-390.png"))

            page.locator("[data-fit-ritual-tab='shampoo']").scroll_into_view_if_needed()
            page.locator("[data-fit-ritual-tab='shampoo']").tap()
            vis = page.evaluate("() => Array.from(document.querySelectorAll('[data-fit-ritual-panel]')).filter(p => !p.hidden).map(p => p.getAttribute('data-fit-ritual-panel'))")
            check("touch tap switches ritual to Gội", vis == ["shampoo"], str(vis))

            page.locator(".fitx-faq__button").nth(1).scroll_into_view_if_needed()
            page.locator(".fitx-faq__button").nth(1).tap()
            faq2 = page.evaluate("() => Array.from(document.querySelectorAll('.fitx-faq__button')).map(b => b.getAttribute('aria-expanded'))")
            check("touch tap opens second FAQ only", faq2 == ["false", "true", "false"], str(faq2))
            page.locator("[data-fit-faq]").screenshot(path=str(SHOTS / "faq-touch-390.png"))
            ctx.close()

            # ---- Reduced motion ----
            ctx = browser.new_context(viewport={"width": 390, "height": 844}, reduced_motion="reduce")
            page = ctx.new_page()
            page.on("request", lambda r: requests_log.append(r.url))
            page.goto(URL, wait_until="networkidle")
            page.locator(".fitx-faq__button").nth(0).click()
            dur = page.evaluate("""() => { const p = document.querySelector('.fitx-faq__panel:not([hidden])');
              const t = document.querySelector('[data-fit-ritual-tab]');
              return { panelAnim: parseFloat(getComputedStyle(p).animationDuration) || 0,
                       tabTrans: parseFloat(getComputedStyle(t).transitionDuration) || 0 }; }""")
            check("reduced motion collapses panel/tab motion", dur["panelAnim"] < 0.01 and dur["tabTrans"] < 0.01, str(dur))
            ctx.close()

            browser.close()

            # ---- No tracking: every request stayed on the fixture origin ----
            external = [u for u in requests_log if not u.startswith(f"http://127.0.0.1:{PORT}")]
            bad = [u for u in requests_log if any(k in u for k in ("analytics", "gtag", "collect", "doubleclick"))]
            check("no external requests during all interactions", not external and not bad,
                  f"total={len(requests_log)} external={len(external)}")
    finally:
        proc.terminate()
        try:
            proc.wait(timeout=5)
        except Exception:
            proc.kill()

    passed = sum(1 for _, ok, _ in results if ok)
    print(f"\n{passed}/{len(results)} checks passed")
    failed = [n for n, ok, _ in results if not ok]
    if failed:
        print("FAILED:")
        for name in failed:
            print(f"  - {name}")
    return 1 if failed else 0


if __name__ == "__main__":
    sys.exit(main())

