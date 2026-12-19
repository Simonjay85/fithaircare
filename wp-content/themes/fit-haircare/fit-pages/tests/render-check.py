#!/usr/bin/env python3
"""FIT Pages render checks against the isolated PHP fixture.

Covers 360/390/768/1440 widths (overflow, tap targets), keyboard flows
(ritual tabs arrows, quiz radios + steps, article TOC), preserved forms
(search branches, 404 product search, contact channels, order tracking),
reduced-motion behaviour, and token contrast. Screenshots for the committed
evidence set land in tests/screenshots/; all sizes land in /tmp.

Server: php -S 127.0.0.1:8931 -t wp-content/themes/fit-haircare
Run:    python3 fit-pages/tests/render-check.py
Exit 1 on any failure.
"""
import json
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

BASE = "http://127.0.0.1:8931/fit-pages/tests/fixture.php"
HERE = Path(__file__).resolve().parent
SHOTS = HERE / "screenshots"
TMP = Path("/tmp/fit-pages-shots")
TMP.mkdir(parents=True, exist_ok=True)
SHOTS.mkdir(parents=True, exist_ok=True)

ROUTES = [
    "article", "home", "archive", "search", "search-product", "search-empty",
    "404", "contact", "ingredients", "ritual", "page-ve-fit", "page-so-sanh",
    "page-chon", "page-legal", "page-tracking",
]
COMMITTED = {"article", "home", "archive", "search", "contact", "ingredients", "ritual", "page-ve-fit", "404"}
WIDTHS = [(360, 740), (390, 844), (768, 1024), (1440, 900)]

failures = []
warnings = []
results = {"routes": {}, "keyboard": {}, "reduced_motion": {}, "contrast": {}}


def check(cond, label, detail=""):
    if not cond:
        failures.append(f"{label} {detail}".strip())
    return cond


def rel_lum(hexcolor):
    h = hexcolor.lstrip("#")
    rgb = [int(h[i:i + 2], 16) / 255 for i in (0, 2, 4)]
    rgb = [c / 12.92 if c <= 0.03928 else ((c + 0.055) / 1.055) ** 2.4 for c in rgb]
    return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2]


def contrast(a, b):
    la, lb = rel_lum(a), rel_lum(b)
    hi, lo = max(la, lb), min(la, lb)
    return (hi + 0.05) / (lo + 0.05)


for fg, bg, minimum, label in [
    ("#082B25", "#FFFFFF", 4.5, "emerald text on white"),
    ("#FFFFFF", "#082B25", 4.5, "white text on emerald hero"),
    ("#DFEAE4", "#082B25", 4.5, "hero lead on emerald"),
    ("#082B25", "#E2EBF0", 4.5, "emerald text on science ice"),
    ("#101416", "#D7C49E", 4.5, "carbon text on champagne CTA"),
    ("#101416", "#C5A06A", 4.5, "carbon text on champagne CTA hover"),
    ("#626B70", "#F5F5F2", 4.5, "muted text on ivory"),
    ("#D7C49E", "#082B25", 3.0, "champagne accent/focus on emerald (non-text)"),
    ("#276A5B", "#FFFFFF", 4.5, "botanical link on white"),
    ("#FFFFFF", "#276A5B", 4.5, "white text on botanical"),
]:
    value = round(contrast(fg, bg), 2)
    results["contrast"][label] = value
    check(value >= minimum, f"contrast {label}", f"{value} < {minimum}")

OVERFLOW_JS = """() => {
  const dw = document.documentElement.clientWidth;
  const offenders = [];
  document.querySelectorAll('*').forEach(el => {
    const r = el.getBoundingClientRect();
    if (r.width > 0 && r.right > dw + 1 && r.left < dw) {
      offenders.push(el.tagName.toLowerCase() + '.' + (el.className.baseVal !== undefined ? '' : String(el.className).slice(0,40)) + ' right=' + Math.round(r.right));
    }
  });
  return { inner: window.innerWidth, client: dw,
    scrollW: document.documentElement.scrollWidth, bodyScrollW: document.body.scrollWidth,
    offenders: offenders.slice(0, 6) };
}"""

TAP_JS = """() => {
  const out = [];
  document.querySelectorAll('a,button,input,select,textarea,summary,[role="tab"],label.fh-opt').forEach(el => {
    const cs = getComputedStyle(el);
    const r = el.getBoundingClientRect();
    if (r.width === 0 || r.height === 0) return;
    if (cs.display === 'none' || cs.visibility === 'hidden' || parseFloat(cs.opacity) < 0.1) return;
    if (el.type === 'hidden') return;
    if (el.classList.contains('screen-reader-text')) return;
    if (cs.pointerEvents === 'none') return;
    // Inline links inside a sentence are exempt from the 24px minimum
    // (WCAG 2.5.8); standalone text links are not.
    const para = el.tagName === 'A' ? el.closest('p') : null;
    const inlineProse = !!para && !el.classList.contains('fit-text-link')
      && para.textContent.trim().length > el.textContent.trim().length + 10;
    out.push({ tag: el.tagName.toLowerCase(), cls: String(el.className.baseVal !== undefined ? '' : el.className).slice(0,30),
      text: (el.textContent || '').trim().slice(0, 28), inline: inlineProse,
      w: Math.round(r.width), h: Math.round(r.height) });
  });
  return out;
}"""


def audit_page(page, route, width):
    info = page.evaluate(OVERFLOW_JS)
    label = f"{route}@{width}"
    check(info["scrollW"] <= info["inner"] + 1, f"overflow doc {label}", str(info))
    check(info["bodyScrollW"] <= info["inner"] + 1, f"overflow body {label}", str(info["bodyScrollW"]))
    for offender in info["offenders"]:
        # Full-bleed 100vw bands are centered; a right edge at ~inner width is the bleed itself.
        warnings.append(f"right-edge {label}: {offender}")
    targets = page.evaluate(TAP_JS)
    small = [t for t in targets if (t["h"] < 24 or t["w"] < 24) and not t.get("inline")]
    tiny_text = [t for t in targets if t["h"] < 44 and t["tag"] in ("button", "input", "summary")]
    check(not small, f"tap targets <24px {label}", str(small[:4]))
    if route == "article":
        hero = page.evaluate("""() => {
          const hero = document.querySelector('.fite-article-hero');
          const cover = document.querySelector('.fite-article-head .fite-article-cover');
          const tracks = hero ? getComputedStyle(hero).gridTemplateColumns.trim().split(/\\s+/).length : 0;
          return { tracks, coverInsideHero: !!hero && !!cover && cover.parentElement === hero };
        }""")
        expected_tracks = 1 if width <= 820 else 2
        check(hero["tracks"] == expected_tracks, f"article hero columns {label}", str(hero))
        check(hero["coverInsideHero"], f"article cover shares hero {label}", str(hero))
    results["routes"].setdefault(route, {})[str(width)] = {
        "overflow_ok": info["scrollW"] <= info["inner"] + 1,
        "offenders": info["offenders"],
        "targets": len(targets),
        "under44_controls": len(tiny_text),
    }
    if tiny_text:
        warnings.append(f"under-44px controls {label}: {tiny_text[:3]}")


def shot(page, route, width):
    path = TMP / f"{route}-{width}.jpg"
    page.screenshot(path=str(path), type="jpeg", quality=72, full_page=True)
    if width in (390, 1440) and route in COMMITTED:
        page.screenshot(path=str(SHOTS / f"{route}-{width}.jpg"), type="jpeg", quality=72, full_page=True)


with sync_playwright() as pw:
    browser = pw.chromium.launch()
    errors_by_route = {}
    for width, height in WIDTHS:
        ctx = browser.new_context(viewport={"width": width, "height": height}, is_mobile=width < 500, has_touch=width < 500)
        page = ctx.new_page()
        page.on("pageerror", lambda exc, r="": errors_by_route.setdefault(r, []).append(str(exc)))
        for route in ROUTES:
            errs = []
            page.on("pageerror", lambda exc, errs=errs: errs.append(str(exc)))
            page.goto(f"{BASE}?route={route}", wait_until="domcontentloaded")
            page.wait_for_timeout(450)
            audit_page(page, route, width)
            shot(page, route, width)
            syntax = page.evaluate("() => document.body.innerText.slice(0,200)")
            check("Fatal error" not in syntax and "mismatch" not in syntax, f"php-clean {route}@{width}", syntax[:120])
            if errs:
                failures.append(f"js-errors {route}@{width}: {errs[:2]}")
        ctx.close()

    # ---------------------------------------------------------- keyboard flows
    ctx = browser.new_context(viewport={"width": 1440, "height": 900})
    page = ctx.new_page()
    kb_errs = []
    page.on("pageerror", lambda exc: kb_errs.append(str(exc)))

    # Ritual tabs: focus first tab, ArrowRight/End/Home move + activate.
    page.goto(f"{BASE}?route=ritual", wait_until="domcontentloaded")
    page.wait_for_timeout(400)
    page.evaluate("() => document.querySelector('[data-fh-tab]').focus()")
    page.keyboard.press("ArrowRight")
    state = page.evaluate("""() => Array.from(document.querySelectorAll('[data-fh-tab]')).map(t => t.getAttribute('aria-selected'))""")
    panel_hidden = page.evaluate("() => document.getElementById('fp-step-conditioner').hidden")
    results["keyboard"]["tabs_arrow_right"] = {"selected": state, "conditioner_visible": not panel_hidden}
    check(state == ["false", "true", "false"] and not panel_hidden, "tabs ArrowRight activates conditioner", str(state))
    page.keyboard.press("End")
    state = page.evaluate("""() => Array.from(document.querySelectorAll('[data-fh-tab]')).map(t => t.getAttribute('aria-selected'))""")
    check(state == ["false", "false", "true"], "tabs End activates serum", str(state))
    page.keyboard.press("ArrowLeft")
    state = page.evaluate("""() => Array.from(document.querySelectorAll('[data-fh-tab]')).map(t => t.getAttribute('aria-selected'))""")
    check(state == ["false", "true", "false"], "tabs ArrowLeft returns to conditioner", str(state))
    focused = page.evaluate("() => document.activeElement.getAttribute('data-fh-tab')")
    check(focused == "conditioner", "tabs focus follows selection", str(focused))

    # Quiz: keyboard-select each radio, advance with the next button.
    page.evaluate("() => document.querySelector('input[name=fh-loc][value=forehead]').focus()")
    page.keyboard.press("Space")
    page.wait_for_timeout(150)
    enabled = page.evaluate("() => !document.querySelector('[data-fh-quiz-next]').disabled")
    check(enabled, "quiz next enabled after keyboard choice step 1")
    page.keyboard.press("Tab")
    page.evaluate("() => document.querySelector('[data-fh-quiz-next]').focus()")
    page.keyboard.press("Enter")
    page.wait_for_timeout(200)
    step2 = page.evaluate("() => !document.querySelector('[data-fh-step='2']')".replace("='2']", '="2"]') + ".hidden")
    check(step2, "quiz step 2 visible after Enter")
    page.evaluate("() => document.querySelector('input[name=fh-sev][value=noticeable]').focus()")
    page.keyboard.press("Space")
    page.evaluate("() => document.querySelector('[data-fh-quiz-next]').focus()")
    page.keyboard.press("Enter")
    page.wait_for_timeout(200)
    page.evaluate("() => document.querySelector('input[name=fh-scalp][value=oily]').focus()")
    page.keyboard.press("Space")
    page.evaluate("() => document.querySelector('[data-fh-quiz-next]').focus()")
    page.keyboard.press("Enter")
    page.wait_for_timeout(250)
    result = page.evaluate("""() => {
      const r = document.querySelector('[data-fh-result]');
      const vis = Array.from(r.querySelectorAll('[data-fh-result-for]')).filter(v => !v.hidden).map(v => v.getAttribute('data-fh-result-for'));
      return { visible: !r.hidden, variant: vis, note: document.querySelector('[data-fh-result-note]').textContent };
    }""")
    results["keyboard"]["quiz_result"] = result
    check(result["visible"] and len(result["variant"]) == 1, "quiz result shows one variant", str(result))
    check("hai bên trán" in result["note"] and "da đầu dầu" in result["note"], "quiz result note echoes choices", result["note"])

    # Editorial article TOC, highlighted summary and related-post layout.
    page.goto(f"{BASE}?route=article", wait_until="domcontentloaded")
    page.wait_for_timeout(500)
    toc = page.evaluate("""() => {
      const grid = document.querySelector('.fite-related .fite-grid');
      const lead = document.querySelector('.fite-article-body .fit-prose > p:first-child');
      return {
        title: document.querySelector('h1')?.textContent.trim(),
        links: document.querySelectorAll('.fite-toc nav a').length,
        minutes: document.querySelector('.fite-meta')?.textContent || '',
        related: document.querySelectorAll('.fite-related .fite-card').length,
        excerpts: document.querySelectorAll('.fite-related .fite-card__excerpt').length,
        twoCardLayout: !!grid?.classList.contains('fite-grid--two'),
        leadBackground: lead ? getComputedStyle(lead).backgroundImage : '',
        heroColumns: document.querySelector('.fite-article-hero') ? getComputedStyle(document.querySelector('.fite-article-hero')).gridTemplateColumns.trim().split(/\\s+/).length : 0,
        coverInsideHero: !!document.querySelector('.fite-article-hero > .fite-article-cover'),
        commentForm: !!document.querySelector('.comment-form textarea'),
      };
    }""")
    results["keyboard"]["article"] = toc
    check("Có gì trong bộ ba" in toc["title"], "editorial article route renders", str(toc))
    check(toc["links"] >= 2, "editorial article TOC built from headings", str(toc))
    check(toc["related"] >= 2 and toc["twoCardLayout"], "editorial related posts fill available grid", str(toc))
    check(toc["excerpts"] == toc["related"], "editorial related cards have preview copy", str(toc))
    check("linear-gradient" in toc["leadBackground"], "editorial article summary lead is highlighted", str(toc))
    check(toc["heroColumns"] == 2 and toc["coverInsideHero"], "editorial article desktop hero is split", str(toc))
    check(toc["commentForm"], "article comment form preserved", str(toc))
    check("Đọc trong" in toc["minutes"], "article reading time preserved", toc["minutes"])
    if kb_errs:
        failures.append(f"js-errors keyboard flows: {kb_errs[:2]}")
    ctx.close()

    # ---------------------------------------------------------- form contracts
    ctx = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True, has_touch=True)
    page = ctx.new_page()

    def body_text(route):
        page.goto(f"{BASE}?route={route}", wait_until="domcontentloaded")
        page.wait_for_timeout(350)
        return page

    p = body_text("search")
    form = p.evaluate("""() => {
      const f = document.querySelector('.fit-search-inline');
      return { method: f.method, name: f.querySelector('input[type=search]').name,
        value: f.querySelector('input[type=search]').value, hiddenPost: !!f.querySelector('input[name=post_type]'),
        cards: document.querySelectorAll('.fj-story').length };
    }""")
    results["routes"].setdefault("forms", {})["search_posts"] = form
    check(form["method"] == "get" and form["name"] == "s" and form["value"] == "gừng" and not form["hiddenPost"] and form["cards"] >= 1,
          "search(posts) form contract", str(form))

    p = body_text("search-product")
    form = p.evaluate("""() => {
      const f = document.querySelector('.fit-search-inline');
      const h = f.querySelector('input[name=post_type]');
      return { hidden: h ? h.value : null, productCards: document.querySelectorAll('[data-fit-product-card],[data-fit-shop-product-card]').length,
        grid: !!document.querySelector('[data-fit-product-grid]') };
    }""")
    results["routes"]["forms"]["search_product"] = form
    check(form["hidden"] == "product" and form["productCards"] >= 1 and form["grid"], "search(product) branch preserved", str(form))

    p = body_text("404")
    form = p.evaluate("""() => {
      const f = document.querySelector('.fit-search-inline');
      const h = f.querySelector('input[name=post_type]');
      return { hidden: h ? h.value : null, code: document.querySelector('.fit-not-found__code').textContent.trim(),
        shop: document.querySelector('.fit-not-found__actions a').getAttribute('href') };
    }""")
    results["routes"]["forms"]["404"] = form
    check(form["hidden"] == "product" and form["code"] == "404" and "cua-hang" in form["shop"], "404 product search preserved", str(form))

    p = body_text("contact")
    links = p.evaluate("""() => Array.from(document.querySelectorAll('.fit-contact-grid a')).map(a => a.getAttribute('href'))""")
    text = p.inner_text("body")
    results["routes"]["forms"]["contact_links"] = links
    check(any(h and h.startswith("tel:+84769679184") for h in links), "contact tel preserved", str(links))
    check(any(h and "zalo.me/0769679184" in h for h in links), "contact zalo preserved", str(links))
    check("90/5 Yên Thế" in text and "0315755766" in text, "contact address/tax preserved")
    check("/tra-cuu-don-hang/" in text or any(h and "tra-cuu" in h for h in links), "contact order-tracking link preserved", str(links))
    contact_ui = p.evaluate("""() => ({
      heroActions: Array.from(document.querySelectorAll('.fpc-hero__actions a')).map(a => a.href),
      messageTemplates: document.querySelectorAll('.fpc-message-template').length,
      orderCard: !!document.querySelector('.fpc-order-card[href*="tra-cuu-don-hang"]'),
      productLinks: Array.from(document.querySelectorAll('.fpc-band__actions a')).map(a => a.href),
      orderFaq: !!Array.from(document.querySelectorAll('.fpc-faq summary')).find(s => s.textContent.includes('theo dõi đơn hàng'))
    })""")
    results["routes"]["forms"]["contact_experience"] = contact_ui
    check(any(h.startswith("tel:+84769679184") for h in contact_ui["heroActions"]), "contact hero call CTA", str(contact_ui))
    check(any("zalo.me/0769679184" in h for h in contact_ui["heroActions"]), "contact hero Zalo CTA", str(contact_ui))
    check(contact_ui["messageTemplates"] == 3, "contact message examples render", str(contact_ui))
    check(contact_ui["orderCard"] and contact_ui["orderFaq"], "contact order card + FAQ render", str(contact_ui))
    check(any("cua-hang" in h for h in contact_ui["productLinks"]) and any("so-sanh" in h for h in contact_ui["productLinks"]),
          "contact product + comparison CTAs", str(contact_ui))
    form_state = p.evaluate("""() => {
      const f = document.querySelector('form.fpc-form');
      return f ? { method: f.method, action: f.getAttribute('action'),
        fields: Array.from(f.querySelectorAll('[name]')).map(el => el.getAttribute('name')) } : null;
    }""")
    results["routes"]["forms"]["contact_form"] = form_state
    check(form_state and form_state["method"] == "post" and "admin-post.php" in (form_state["action"] or ""),
          "contact request form posts to admin-post", str(form_state))
    check(form_state and all(n in form_state["fields"] for n in
          ["action", "fit_contact_nonce", "fit_contact_website", "fit_contact_name",
           "fit_contact_email", "fit_contact_topic", "fit_contact_message"]),
          "contact form fields + nonce + honeypot present", str(form_state))

    p = body_text("page-tracking")
    check(p.query_selector("form.woocommerce-order-tracking") is not None, "order tracking form preserved on tra-cuu page")

    p = body_text("ingredients")
    text = p.inner_text("body")
    check("Đọc nhãn theo ba bước" in text and "INCI là gì?" in text and "in trên chai tại thời điểm mua là thông tin chuẩn cuối cùng" in text,
          "ingredients structured copy preserved")
    check(text.count("Xem Active Shampoo") >= 1 and "Xem Serum Phyto Boost" in text, "ingredients product links preserved")

    p = body_text("page-legal")
    text = p.inner_text("body")
    check("Chờ FIT xác nhận nội dung chính thức." in text, "legal draft placeholder preserved verbatim", text[:200])
    check("trang Liên hệ" in text, "legal note signpost rendered")

    p = body_text("page-ve-fit")
    counts = p.evaluate("""() => ({ tabs: document.querySelectorAll('[data-fh-tab]').length,
      faqs: document.querySelectorAll('.fh-faq details').length,
      quizzes: document.querySelectorAll('[data-fh-quiz]').length })""")
    results["routes"]["forms"]["ve_fit_blocks"] = counts
    check(counts["tabs"] == 3 and counts["faqs"] == 3, "about page inserts ritual + faq blocks", str(counts))

    p = body_text("page-chon")
    counts = p.evaluate("""() => ({ quizzes: document.querySelectorAll('[data-fh-quiz]').length,
      tabs: document.querySelectorAll('[data-fh-tab]').length })""")
    check(counts["quizzes"] == 1 and counts["tabs"] == 3, "chon-san-pham inserts quiz once + ritual", str(counts))

    p = body_text("page-so-sanh")
    check(p.locator(".compare-prices tbody tr").count() == 4, "four comparison rows")
    for scent in ("ginger", "oudwood"):
        check(p.locator(f'.compare-pair a[href*="huong={scent}"]').count() == 1, f"comparison links to {scent}")
    imgs = p.evaluate("""() => Array.from(document.querySelectorAll('.compare-pair img')).map(i => i.getAttribute('src'))""")
    check(len(imgs) == 2 and all("duet-" in s for s in imgs), "so-sanh scent figures rendered", str(imgs))

    p = body_text("home")
    home_state = p.evaluate("""() => ({ feature: !!document.querySelector('.fj-hub-card--lead'),
      search: !!document.querySelector('.fj-hub-search input[name=s]') && document.querySelector('.fj-hub-search input[name=post_type]')?.value === 'post',
      cards: document.querySelectorAll('.fj-hub-card').length,
      topics: document.querySelectorAll('.fj-hub-topics a').length,
      steps: document.querySelectorAll('.fj-hub-step').length,
      highPriority: document.querySelectorAll('.fj-hub-card img[fetchpriority="high"]').length })""")
    check(home_state["feature"] and home_state["search"] and home_state["cards"] >= 3
      and home_state["topics"] >= 2 and home_state["steps"] == 3 and home_state["highPriority"] == 1,
      "kien-thuc editorial hub contract", str(home_state))

    # Live Gutenberg content renders exactly once; slug is /ve-fit/ (there is
    # no /gioi-thieu/ route); templates emit no <title>/meta of their own, so
    # the theme SEO fallback (inc/seo-fallback.php, untouched) keeps owning it.
    for route, sentinel in [("page-ve-fit", "fixture-content-ve-fit"),
                            ("contact", "fixture-content-lien-he"),
                            ("ingredients", "fixture-content-thanh-phan")]:
        p = body_text(route)
        counts = p.evaluate("""(s) => {
          const html = document.documentElement.innerHTML;
          return { sentinel: html.split(s).length - 1,
            titles: document.querySelectorAll('head title').length,
            descriptions: document.querySelectorAll('head meta[name=description]').length,
            gioiThieu: html.includes('/gioi-thieu/') };
        }""", sentinel)
        results["routes"]["forms"][f"content_once_{route}"] = counts
        # Contact redesign has no editor-body slot (DB content untouched);
        # other routes still render editor content exactly once.
        expected_sentinel = 0 if route == "contact" else 1
        check(counts["sentinel"] == expected_sentinel, f"editor content count {route}", str(counts))
        check(counts["titles"] <= 1 and counts["descriptions"] == 0, f"no template-emitted title/meta {route}", str(counts))
        check(not counts["gioiThieu"], f"no /gioi-thieu/ route referenced {route}", str(counts))
    ctx.close()

    # ---------------------------------------------------------- reduced motion
    ctx = browser.new_context(viewport={"width": 1440, "height": 900}, reduced_motion="reduce")
    page = ctx.new_page()
    page.goto(f"{BASE}?route=article", wait_until="domcontentloaded")
    page.wait_for_timeout(400)
    dur = page.evaluate("""() => {
      const el = document.querySelector('.fj-frame img') || document.querySelector('.fit-article__cover img') || document.querySelector('.fite-article-cover img');
      return el ? getComputedStyle(el).transitionDuration : 'none';
    }""")
    results["reduced_motion"]["article_img_transition"] = dur
    try:
        seconds = float(dur.replace("ms", "").replace("s", "")) / (1000 if "ms" in dur else 1)
    except ValueError:
        seconds = 99
    check(seconds < 0.001, "reduced motion kills image transitions", str(dur))
    page.goto(f"{BASE}?route=ritual", wait_until="domcontentloaded")
    page.wait_for_timeout(350)
    page.click("label.fh-opt:has(input[name=fh-loc][value=crown])")
    page.click("[data-fh-quiz-next]")
    page.wait_for_timeout(200)
    step2 = page.evaluate("() => !document.querySelector('[data-fh-step=\"2\"]').hidden")
    results["reduced_motion"]["quiz_step2"] = step2
    check(step2, "quiz still advances under reduced motion (touch/click)")
    ctx.close()
    browser.close()

summary = {
    "status": "FAIL" if failures else "PASS",
    "failures": failures,
    "warnings": warnings,
    "results": results,
}
Path("/tmp/fit-pages-results.json").write_text(json.dumps(summary, ensure_ascii=False, indent=1), encoding="utf-8")
print(json.dumps({"status": summary["status"], "failures": failures, "warnings": warnings[:12],
                  "contrast": results["contrast"], "keyboard": results["keyboard"]}, ensure_ascii=False, indent=1))
sys.exit(1 if failures else 0)
