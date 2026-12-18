# FIT Haircare Vietnam — Visual QA Report (Phase 5)

Date: 2026-12-19 · Companion: `reports/implementation-plan.md`

> **Scope honesty:** everything in §1 is **code-level QA** run locally in the clone
> `~/workspace/fithaircare` (shell/Python checks). **No browser was opened, no page
> was rendered, no screenshot was taken.** Nothing in this report is visual evidence.
> §2 lists what remains visually unverified; §3 is the manual script to close that gap.

## 1. Checks performed (code-level) and results

| # | Check | Method | Result |
|---|---|---|---|
| 1 | CSS brace/paren balance, all changed/new CSS (8 files) | Strip comments/strings, count `{}`/`()` | **PASS** all 8: `assets/css/home.css` 139/139, `assets/css/theme.css` 1183/1183, `assets/css/components.css` 75/75, `fit-pages/assets/css/fit-pages.css` 387/387, `fit-pages/assets/css/fit-pages-editor.css` 12/12, `fit-shop/assets/css/shop.css` 402/402, `inc/fit-interactions/assets/css/fit-interactions.css` 152/152, `reports/prototypes/prototypes.css` 213/213. Parens balanced in all. (Paths under `wp-content/themes/fit-haircare/` unless shown.) |
| 2 | JSON validity | `json.loads` | **PASS**: `wp-content/themes/fit-haircare/theme.json`, `design/design-tokens.json`, and all 5 theme `block.json` (`fit-shop/blocks/products/`, `inc/fit-interactions/blocks/{faq,faq-item,hair-quiz,ritual}/`). |
| 3 | SVG XML validity | XML parser | **PASS** 3/3: `design/color-palette.svg` (viewBox 0 0 1200 780), `design/brand-board.svg` (1200×800), `design/product-color-board.svg` (1200×860). Well-formed only — rendering not checked. |
| 4 | Old palette remnants | Case-insensitive grep of `#22150B`, `#D98E2B`, `#150C05`, `#221609` across whole repo excl. `.git` | **PASS with note**: `#D98E2B`, `#150C05`, `#221609` = 0 hits anywhere. `#22150B` = 5 hits, **only in test fixtures**: `wp-content/themes/fit-haircare/inc/fit-interactions/tests/fixture.php` (1), `wp-content/themes/fit-haircare/tests/fit365-home/fixture.html` (4). Zero remnants in live CSS/PHP/JSON/docs. Fixture hits are historical test data — update with the test track if fixtures are regenerated; not a deploy blocker. |
| 5 | Prototype internal links + image existence | HTML parse of 10 prototype pages; resolve every local `href`/`src` against filesystem | **PASS**: 0 broken links, 0 missing images. 75 `<img>` tags, 34 unique sources, all resolving to existing files under `wp-content/themes/fit-haircare/assets/images/`; all 75 carry `alt` attributes. Per page imgs: homepage 27, product 11, shop 11, blog 7, routine 5, science 5, category 4, about 3, contact 1, index 1. |
| 6 | Prototype content labelling | Grep | **PASS**: all 10 prototype HTML files carry unverified/prototype labelling; prices shown (535.000đ / 625.000đ / 1.500.000đ / 1.100.000đ / 2.400.000đ etc.) are explicitly marked as awaiting WooCommerce reconciliation. No fabricated ratings/reviews found; clinical/regrowth language appears only in negated/disclaimer form. |
| 7 | Pattern block balance (11 new patterns) | Parse `<!-- wp:… -->` tokens, stack-check open/close/self-closing | **PASS** 11/11: no unclosed or mismatched blocks. Opens/closes: comparison-table 5/5, faq-section 8/8, final-cta 7/7, hero-collection 11/11, ingredient-cards 22/22, product-collection-grid 5/4+1 self-closing, questionnaire 6/5+1 self-closing (`fit/hair-quiz`), routine-3-steps 20/20, science-section 11/11, shop-by-concern 30/30, value-props 19/19. All 11 are `<?php` files returning a markup string, matching `patterns/fit-home-*.php` convention. |
| 8 | Pattern ↔ CSS class coverage | Compare `fit-c-*` classes used in patterns vs defined in `components.css` | **PASS**: every `fit-c-*` class used by the patterns is defined in `components.css` (22 pattern classes, 23 CSS classes). |
| 9 | Questionnaire non-diagnostic wording | Read `patterns/questionnaire.php`, grep patterns for DHT/clinical/regrowth/treatment claims | **PASS**: explicit note "không phải chẩn đoán và không thay thế tư vấn y tế"; shop-by-concern carries the same disclaimer. No DHT/clinical/regrowth claim in any pattern. |
| 10 | `functions.php` append block sanity | `git diff` + read | **PASS (static)**: diff is **+74/−0**, one append block at local lines 383–456, nothing existing modified. Constants `FIT_HAIRCARE_DIR`/`FIT_HAIRCARE_URI` already defined (lines 13–14); enqueue dependency handle `fit-haircare-theme` exists (line 104, enqueued at default priority 10; components enqueue at priority 20 — correct order); `file_exists` guard before enqueue; pattern registration guards `function_exists`, skips missing files and non-string content; 3 new function names, no duplicates. **Not run**: `php -l` (no PHP in this environment) and no WordPress runtime — see §2. |
| 11 | Contrast pairs (DESIGN tokens) | Recomputed WCAG 2.x relative-luminance ratios, 26 pairs | **PASS** all 26 at AA normal text (≥4.5:1). Key pairs: Carbon `#101416` on Ivory `#F5F5F2` 16.96, on White 18.52; Muted `#626B70` on Ivory 4.99, on White 5.45, **on Science `#E2EBF0` 4.51 (borderline — do not shrink/lighten muted text on science sections)**; White on Primary `#082B25` 15.19; Gold `#D7C49E` on Primary 8.88; Silver `#BFC6CB` on Primary 8.79; Carbon on Gold CTA 10.83, on Gold-hover `#C5A06A` 7.60; Botanical `#276A5B` on White 6.37 / Ivory 5.83; Primary on Science 12.57; Gold/Silver/Ivory on Carbon 10.83/10.72/16.96; collection accents on White: Keep `#47738F` 5.10, Ginger `#93643D` 5.08, Oud `#61594B` 6.91; highlights on collection darks: Phyto `#78A69A`/`#061E19` 6.39, Keep `#93B5C8`/`#101F30` 7.68. Ratios are for flat token pairs only — text over photography/gradients still needs in-context checks. |
| 12 | Components CSS a11y features present | Grep `components.css` / `prototypes.css` | **PASS (presence only)**: `:focus-visible` styles, ≥44px touch targets, `@media (max-width: 781px)` / `(min-width: 782px)` breakpoints, `prefers-reduced-motion` block in both files. Behaviour not rendered/tested. |
| 13 | Font binaries | Magic bytes + references | **PASS locally**: `manrope-latin.woff2` (24,532 B) and `manrope-vietnamese.woff2` (8,388 B) are valid `wOF2`; referenced from `theme.css` `@font-face` and `theme.json` `fontFace`. **Not on live** — SSH-copy required (implementation plan §4b); until then headings fall back. |
| 14 | Git inventory | `git status` | 22 modified + 42 untracked = 64 files at Phase 5 start (+2 Phase 5 reports = 66). Local clone shallow at `63dc8e1`; pushed `d6ceae3`/`c0f3fe4` not present locally — reconcile with `origin/main` before pushing. Full manifest: implementation plan §4. |
| 15 | Homepage untouched in Phase 4 | `git diff --name-only` | **CONFIRMED**: `front-page.php` not modified; only `home.css` (token track) and `tests/fit365-home/validate_blocks.py` match "home". No pattern has been inserted anywhere. |

## 2. What was NOT visually verified

- No rendering of prototypes, patterns, or live/staging pages at any viewport.
  Layout, overflow, text/product overlap, image cropping, Vietnamese diacritic
  rendering in Manrope, and SVG board appearance are all unchecked visually.
- No WordPress editor check: pattern discovery/duplicate registration (file headers
  + manual `register_block_pattern()`), block validation on insert, editor styles.
- No PHP execution: `php -l`, pattern `include` return values, enqueue order on a
  real request, fatal-error check.
- No WooCommerce behaviour: product grid pattern against real products, cart,
  checkout, variations, sticky buy bar.
- No performance (LCP/CLS/INP), SEO/schema, or accessibility-tool audit.
- Prices, claims, packaging (twist cap vs pump), serum identity: content blockers,
  see implementation plan §2.

## 3. Manual QA script (parent / SSH deployer)

Run on staging if available, else live immediately after the additive Phase 4 deploy
(it is inert until patterns are inserted). Capture before/after screenshots per
DESIGN §10. Record browser + device for each pass.

**A. Pre-deploy (server)**
1. Back up per §4. Run `php -l` on live `functions.php` (before and after append)
   and on each copied pattern file.
2. Confirm `patterns/` on live contains only the pre-existing `fit-home-*.php`
   (no filename collision with the 11 new files) and `assets/css/components.css`
   does not already exist; if either exists, diff before overwriting.
3. Copy fonts (2 WOFF2 + OFL txt); request each font URL — expect HTTP 200,
   `font/woff2`.

**B. Editor pattern check**
4. wp-admin → edit a draft page → inserter → Patterns → category "FIT — Thành phần":
   exactly 11 patterns, each once, Vietnamese titles as registered.
5. Insert each pattern once into the draft; save; reload editor — no "invalid
   content / block validation" errors; preview draft front-end.
6. Questionnaire pattern: quiz renders and completes; non-diagnostic note visible.

**C. Responsive visual pass** — widths **360 / 390 / 768 / 1024 / 1440** px.
Pages: homepage, shop, one category, one product (PDP), routine/science/blog/about/
contact (or the draft page holding all 11 patterns until real pages exist), cart,
checkout. At each width check: no horizontal scroll; H1/H2 wrap without overlap;
product images not cropped through label/cap; buttons ≥44px and tappable; header/
mobile nav opens, closes, traps focus sensibly; footer links legible; gold CTA text
readable; muted text on science-blue sections still legible (borderline 4.51:1).
7. Keyboard-only pass at 1440: visible focus on nav, buttons, FAQ toggles, quiz.
8. `prefers-reduced-motion` emulation: no non-essential animation.
9. Vietnamese text sample (ă â đ ê ô ơ ư + tones) in headings (Manrope) and body
   (Be Vietnam Pro): no missing-glyph boxes, no fallback-font switch mid-word.

**D. WooCommerce review (no real order)**
10. Add a product (and a variation, if any) to cart from shop and PDP; cart page
    quantities/totals correct; proceed to checkout; verify fields, shipping/payment
    options render; **stop before placing an order** (or use a clearly-marked test
    order only with owner approval). Empty the cart afterwards.
11. Product-collection-grid pattern on the draft: real products/prices render, or
    graceful empty state — no PHP notices.

**E. Post-deploy live verification**
12. Homepage/shop/PDP return HTTP 200 with indexable meta (check robots meta, not
    just page load); no new console errors; `components.css` loads (200) after
    `theme.css`; cache/CDN purged if applicable.
13. File the screenshots + this checklist with pass/fail per item; only then mark
    visual QA done.

## 4. Rollback plan

Convention: backups under `/var/backups/fitvn/<YYYYMMDD-HHMM>-phase4/` on the server
(create before touching live; keep until visual QA passes).

**Back up first (copy, preserving paths):**
- Live `wp-content/themes/fit-haircare/functions.php` → `…/functions.php.bak`
  (also record its checksum/line count).
- Directory listings of live `patterns/` and `assets/css/` and `assets/fonts/`
  (to prove which files are new). If any same-name file already exists live, back
  up that file individually before overwriting.

**Rollback steps (reverse order of deploy):**
1. `functions.php`: restore the backup copy, **or** delete only the appended Phase 4
   block (from the blank line + `/** Phase 4 additive Gutenberg components…` docblock
   to end of file; local lines 383–456). Restoring the backup is safer. `php -l`
   after. This alone disables enqueue + pattern registration.
2. Remove the 12 copied files: `assets/css/components.css` and the 11
   `patterns/{hero-collection,value-props,shop-by-concern,routine-3-steps,science-section,ingredient-cards,comparison-table,faq-section,final-cta,product-collection-grid,questionnaire}.php`.
   Do **not** remove pre-existing `patterns/fit-home-*.php`.
3. Fonts: removing `manrope-latin.woff2` / `manrope-vietnamese.woff2` /
   `OFL-Manrope.txt` is optional (inert if unreferenced after step 1 only if token
   CSS is also rolled back; `theme.css`/`theme.json` references come from the token
   track — coordinate, don't strand 404s or remove fonts other pages now use).
4. If any pattern was inserted into page content, remove those blocks from the page
   (or restore the page revision) — file rollback does not edit post content.
5. Purge page/object cache; verify homepage + shop HTTP 200, no console errors,
   editor no longer lists "FIT — Thành phần".
6. Token/contact track rollback, if ever needed, is separate: restore per-file
   backups taken at that deploy; never bulk-restore the whole theme from repo
   `main` (live diverges).

## 5. Mockup pages implementation — in progress, manifest to be updated

The user has uploaded 9 page mockups and implementation agents are building
homepage/shop/about/science/journal/article/routine/return-policy pages from them
in parallel with this QA. **Those pages are outside Phases 1–4 scope**: they were
not code-checked here, no visual QA has been performed on them, and the deploy
manifest in `reports/implementation-plan.md` §4 covers Phases 1–4 (+ earlier
DESIGN/font/contact-token tracks) only — **it is not a complete final manifest for
theme files**. The parent/coordinator must extend the manifest with the mockup-page
files (and re-run §1-style checks + the §3 script against them) before release.

## 6. Mockup pages QA (coordinator update 2026-12-19)

Code-level checks by implementing agents (no PHP binary, no screenshots):
homepage/shop block balance 10/10, CSS 60/60, no mockup prices/claims;
editorial CSS 157/157, pattern balance ok, journal/article dynamic loops;
guide/policy CSS 101/101, return form nonce+honeypot handler, 12 policy
placeholders flagged. Catalogue 2027 applied to copy; study stats carry
research context. Manual QA still required on staging/live: php -l all new
templates, homepage + /cua-hang/ + ve-fit + khoa-hoc + kien-thuc + article +
cham-soc-toc-thua + doi-tra at 360/390/768/1024/1440, quiz/add-to-cart,
return form mail delivery, editor pattern insertion.
