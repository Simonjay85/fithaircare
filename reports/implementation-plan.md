# FIT Haircare Vietnam — Implementation Plan (Phase 5: QA & Release Prep)

Date: 2026-12-19 · Status: **not deployed by this document** · Companion: `reports/visual-qa-report.md`

Authority: `DESIGN.md` v1.0 (proposed Vietnamese-market identity, not an official UK
brand guideline). Live code diverges from repo `main` (palette/theme), so every live
change below is a **surgical file copy / append-block merge by the SSH holder** —
never a whole-theme or whole-CSS overwrite.

## 1. Phases summary — what was done

| Phase | Deliverable | State |
|---|---|---|
| 0 (earlier) | `DESIGN.md` (pushed `d6ceae3` per handoff); token migration text (pushed `c0f3fe4` per handoff); Manrope WOFF2 binaries local only in `assets/fonts/` (connector cannot push binaries); contact redesign (pre-existing, separate track) | Text pushed; fonts not delivered; see §4 note on local clone |
| 1 — Audit | `reports/website-audit.md`: UK range verified = 6 products, all 250 ml (Phyto Boost serum, Keep-Thick serum/treatment, Active Shampoo Ginger, Active Shampoo Oud Wood, conditioner variants — see audit §2 for exact list/prices); VN gap analysis vs DESIGN | Done; 2 blocking findings (§2) |
| 2 — Brand system | `docs/brand/*.md` (9 files: BRAND-DNA, BRAND-GUIDELINES, COLOR-SYSTEM, PRODUCT-COLOR-SYSTEM, TYPOGRAPHY, ART-DIRECTION, IMAGE-GENERATION-PROMPTS, COMPONENT-GUIDELINES, DESIGN-QA-CHECKLIST), `design/design-tokens.json`, `design/color-palette.svg`, `design/brand-board.svg`, `design/product-color-board.svg` (all XML-validated, Phase 5 re-validated) | Done; all marked *Proposed* |
| 3 — Prototypes | `reports/prototypes/` 11 files: `index.html`, `prototypes.css`, full `homepage.html` / `shop.html` / `product.html`, section-level `category.html` / `routine.html` / `science.html` / `blog.html` / `about.html` / `contact.html`. Prices taken from repo and labelled unverified in-page; 34 unique existing theme images reused (75 `<img>` tags); tag/link/img checks passed (Phase 5 re-ran: 0 broken) | Done; review artifact only, not deployable code |
| 4 — Theme components | Additive only: `assets/css/components.css` (new), 11 new patterns in `patterns/`, one append-only block at end of `functions.php` (enqueue + editor style + pattern-category/registration). Questionnaire pattern wraps existing `fit/hair-quiz` block with explicit non-diagnostic wording. Homepage template (`front-page.php`) deliberately untouched — no section insertion yet | Done locally; not on live |
| 5 — QA & release prep | This file + `reports/visual-qa-report.md`: code-level QA re-run, surgical deploy manifest (§4), manual visual-QA script + rollback plan (companion report) | This phase; no push, no deploy |

## 2. Blocking decisions (before any content/theming release)

1. **Serum identity (BLOCKING).** VN catalog has one serum: SKU `FIT-KT-250` under
   slug `phyto-boost`; Keep-Thick has **no separate VN product**, while the UK sells
   Phyto Boost and Keep-Thick as two distinct serums. Owner must decide: is the VN
   serum Phyto Boost, Keep-Thick, or a relabel — and does Keep-Thick enter the VN
   range? Until then: do not assign DESIGN §4 collection themes to the serum, do not
   publish Keep-Thick pages/copy, do not rename slug/SKU (SEO + order history).
2. **UK clinical claims authorization (BLOCKING for claims copy).** UK pages carry
   DHT-blocking, growth-stimulation and clinical-percentage claims (incl. 90-day
   studies). Evidence, VN regulatory compliance and authorization to reuse are
   **unverified**. Keep current restrained VN copy; import no UK claim, INCI list,
   review, rating or certification without documented authorization. Note packaging:
   UK serum is a **twist cap, not a pump** — DESIGN §6 "preserve the pump" wording and
   any image prompt must be corrected against actual VN packaging before generation.
3. **Content verification.** Prototype prices (e.g. shampoo 535.000đ, conditioner
   625.000đ, serum 1.500.000đ, Duo 1.100.000đ, Trio 2.400.000đ — as labelled in
   prototypes) must be reconciled with live WooCommerce price/stock before any page
   uses them. Same for contact details, delivery/returns terms, ingredient lists.

## 3. Remaining work & sequencing

Order matters; steps 1–2 gate everything content-facing. Steps 3–4 are safe to do
first because Phase 4 is additive and inert until patterns are inserted into a page.

1. **Owner decisions** (§2.1 serum, §2.2 claims) + verify VN packaging (twist cap),
   asset rights for UK imagery.
2. **Font binary delivery:** SSH-copy the 2 Manrope WOFF2 + `OFL-Manrope.txt` to live
   `assets/fonts/` (manifest §4b). Without them, `theme.css`/`theme.json` Manrope
   references 404 and headings fall back to Be Vietnam Pro/system — visually
   acceptable, but not the design. Verify Vietnamese glyph rendering after copy.
3. **Phase 4 surgical deploy (additive, low risk):** copy `components.css` + 11
   pattern files whole; append the `functions.php` block only (§4d). Back up first
   (companion report, rollback). This changes nothing visible until a pattern is
   inserted — `components.css` only styles `.fit-c-*` classes.
4. **Editor + visual QA on staging/live** per companion report script (breakpoints
   360/390/768/1024/1440, pattern insertion in editor, WooCommerce cart/checkout
   review without a real order). No visual QA has been done yet — Phase 5 was
   code-level only.
5. **Homepage section insertion decision:** which Phase 4 patterns go into
   `front-page.php`/homepage content, in what order (DESIGN §7 order), and whether
   insertion is via editor (post content) or template edit. Deliberately not done in
   Phase 4. Requires owner approval + before/after screenshots.
6. **Token/contact live reconciliation:** confirm which pre-existing token-migration
   and contact files are already live vs only pushed to GitHub; deploy any remainder
   surgically per-file (live diverges from `main`; never copy whole `theme.css` /
   `fit-pages.css` / `shop.css` over live without diffing against live first).
7. **Content build-out** (only after 1): shop/category/PDP/science/blog/about/contact
   per prototypes, verified prices/claims, collection themes per resolved serum
   identity, campaign imagery with correct packaging.
8. **Release verification:** live checks (HTTP 200 + index meta, not just page load),
   SEO/schema, performance targets (DESIGN §9), record rollback reference.

## 4. Surgical deploy manifest

Inventory basis: `git status` in local clone `~/workspace/fithaircare` at Phase 5
start — **22 modified + 42 untracked = 64 files**; plus the 2 Phase 5 reports =
**66 files** total. Local clone is shallow at `63dc8e1` (merge PR #42) and does
**not** contain `d6ceae3`/`c0f3fe4`, so already-pushed DESIGN/token text still shows
as dirty/untracked locally. **Before any push, fetch and reconcile against
`origin/main`** to avoid re-pushing or conflicting with those commits. "Already
pushed" below is per parent handoff, not locally verifiable.

Composition of the 64: Phase 1–4 new work = 38 files (audit 1 + brand docs 9 +
design 4 + prototypes 11 + `components.css` 1 + patterns 11 + `functions.php`
append 1); earlier DESIGN/fonts = 4 (`DESIGN.md` + 3 font files); pre-existing
contact/token track = 22 (21 modified + `template-parts/contact-experience.php`).

### (a) Text — pushable to GitHub via connector
All 66 files except the 2 WOFF2 binaries = **64 text files** (62 of the original 64
+ 2 Phase 5 reports). Includes everything in (c) and (d) below; buckets overlap by
design — (a) is the transport, (c)/(d) are the destination.

### (b) Binary — SSH-copy only (cannot push via connector)
| File | Size |
|---|---|
| `wp-content/themes/fit-haircare/assets/fonts/manrope-latin.woff2` | 24,532 B |
| `wp-content/themes/fit-haircare/assets/fonts/manrope-vietnamese.woff2` | 8,388 B |

`wp-content/themes/fit-haircare/assets/fonts/OFL-Manrope.txt` (4,387 B) is text —
pushable, but copy it with the fonts so the licence ships with them. Both WOFF2
verified locally: `wOF2` magic bytes present. Referenced by `theme.css`
`@font-face` (lines ~73–91) and `theme.json` `fontFace` (`file:./assets/fonts/…`).

### (c) Docs/reports only — repo, no live deploy (28 files)
- `DESIGN.md` (already pushed `d6ceae3` per handoff)
- `design/design-tokens.json`, `design/color-palette.svg`, `design/brand-board.svg`,
  `design/product-color-board.svg` (4)
- `docs/brand/ART-DIRECTION.md`, `BRAND-DNA.md`, `BRAND-GUIDELINES.md`,
  `COLOR-SYSTEM.md`, `COMPONENT-GUIDELINES.md`, `DESIGN-QA-CHECKLIST.md`,
  `IMAGE-GENERATION-PROMPTS.md`, `PRODUCT-COLOR-SYSTEM.md`, `TYPOGRAPHY.md` (9)
- `reports/website-audit.md` (1)
- `reports/prototypes/` — `index.html`, `homepage.html`, `shop.html`, `product.html`,
  `category.html`, `routine.html`, `science.html`, `blog.html`, `about.html`,
  `contact.html`, `prototypes.css` (11)
- `reports/implementation-plan.md`, `reports/visual-qa-report.md` (2, Phase 5)

### (d) Theme files — surgical live deploy (38 files)
**Phase 4 additive (13) — the only new-code deploy in this plan:**
- Copy whole (new files, no live counterpart expected — confirm before overwrite):
  `wp-content/themes/fit-haircare/assets/css/components.css` and
  `wp-content/themes/fit-haircare/patterns/` — `hero-collection.php`,
  `value-props.php`, `shop-by-concern.php`, `routine-3-steps.php`,
  `science-section.php`, `ingredient-cards.php`, `comparison-table.php`,
  `faq-section.php`, `final-cta.php`, `product-collection-grid.php`,
  `questionnaire.php` (12 files). Note: `patterns/fit-home-hero.php` and
  `fit-home-follicle.php` already exist in repo/live — do not touch.
- Merge append-only (1): `wp-content/themes/fit-haircare/functions.php` — append
  **only** the Phase 4 block (local lines 383–456: blank line + docblock +
  `fit_haircare_component_assets()`, `fit_haircare_component_editor_style()`,
  `fit_haircare_register_component_patterns()` + 3 `add_action` calls; local diff is
  +74/−0). Never copy the whole local `functions.php` over live.

**Pre-existing contact/token track (22) — already pushed as text (`c0f3fe4` token
migration per handoff); live status to confirm per file, deploy remainder surgically
(diff against live first, whole-CSS copies forbidden):**
Modified (21): `assets/css/home.css`, `assets/css/theme.css`, `theme.json`,
`fit-pages/README.md`, `fit-pages/assets/css/fit-pages-editor.css`,
`fit-pages/assets/css/fit-pages.css`, `fit-pages/bootstrap.php` (mixed: palette
tokens + contact form handler), `fit-pages/templates/fit-pages-contact.php`,
`fit-pages/tests/fixture.php`, `fit-pages/tests/render-check.py`,
`fit-shop/README.md`, `fit-shop/assets/css/shop.css`,
`inc/fit-interactions/README.md`,
`inc/fit-interactions/assets/css/fit-interactions.css`,
`inc/fit-interactions/assets/js/fit-interactions-editor.js`,
`inc/fit-interactions/blocks/faq-item/block.json`,
`inc/fit-interactions/blocks/faq/block.json`,
`inc/fit-interactions/blocks/hair-quiz/block.json`,
`inc/fit-interactions/blocks/ritual/block.json`, `page-lien-he.php`,
`tests/fit365-home/validate_blocks.py` — all under
`wp-content/themes/fit-haircare/`.
New (1): `wp-content/themes/fit-haircare/template-parts/contact-experience.php`.
(Test files in this list are repo-only; do not deploy `tests/` or `fit-pages/tests/`
to live unless already present there.)

**Fonts (3):** the 2 WOFF2 + `OFL-Manrope.txt` from §4b, copied to live
`wp-content/themes/fit-haircare/assets/fonts/`.

Count check: (c) 28 + (d) 38 = 66 ✓ · (a) 64 text + (b) 2 binary = 66 ✓

## 5. Mockup pages implementation — in progress, manifest to be updated

The user has uploaded 9 page mockups and implementation agents are building
homepage/shop/about/science/journal/article/routine/return-policy pages from them
in parallel with this Phase 5 QA. That work is **outside Phases 1–4**: it is not
inventoried in §4, was not QA'd here, and may add/modify theme files (templates,
CSS, patterns) beyond the 66 files counted above. **§4 is therefore not a complete
final manifest for theme files.** The parent/coordinator will update the manifest
after page implementation, re-run code-level checks on the new files, and extend
the visual-QA script coverage to those pages before any release. Sequencing note:
mockup pages likely supersede the §3.5 homepage-insertion decision and parts of
§3.7 — reconcile before deploying either track to live, and apply the §2 blockers
(serum identity, claims, prices, twist-cap packaging) to mockup copy exactly as to
prototype copy.

## 6. Risks / open items carried forward

- Serum identity + claims authorization (§2) — hard blockers for content release.
- No visual QA anywhere yet; prototypes and patterns are code-checked only.
- `php` is not available in this environment — no `php -l` was run on
  `functions.php`/patterns (see companion report). Run `php -l` on the server
  before/after append.
- Patterns carry both WP pattern file headers and manual `register_block_pattern()`
  calls (same convention as existing `fit-home-*.php`). Confirm in the editor that
  each of the 11 appears exactly once under "FIT — Thành phần" and inserts without
  block-validation errors.
- Old-palette remnants: only in test fixtures (companion report) — leave or update
  with the test track, not a live concern.

## 7. Mockup pages + Catalogue 2027 — completed (coordinator update 2026-12-19)

9 user mockups implemented as additive theme work; official Catalogue 2027 VI
(6 products, all 250ml, no prices; Genstone Beauty VN distributor) applied as
verification source over mockup copy. Mockup invented names/sizes/prices rejected;
live Woo prices verified 535k/625k/1.500k/1.100k/2.400k and pulled dynamically.

New theme files (copy whole on surgical deploy):
- CSS: assets/css/pages-home-shop.css, pages-editorial.css, pages-guide-policy.css
- Patterns (11): concern-selector, featured-products, science-band,
  articles-latest, trust-row, shop-routine-band, shop-faq,
  editorial-brand-chapters, editorial-science-principles,
  editorial-journal-intro, editorial-article-tip (in patterns/)
- Templates (6): fit-pages/templates/fit-pages-brand-story.php,
  fit-pages-science.php, fit-pages-journal.php,
  fit-pages-article-editorial.php, fit-pages-thinning-guide.php,
  fit-pages-return-policy.php

Modified theme files (surgical merge, do not copy whole over live):
- front-page.php (hero + concern/science/articles/trust inserts)
- fit-shop/templates/archive-product.php (shop hero/bands)
- templates/front-page.html (mockup-order composition)
- functions.php (3 delimited append blocks: components, home-shop, editorial)
- fit-pages/bootstrap.php (guide/policy append block; also token/contact edits)

Owner decisions before publish: serum SKU identity (catalogue 2 serums vs Woo
1 SKU FIT-KT-250), return-policy 12 placeholders, skincare products mixed in
hair shop archive, newsletter provider, London/founding story verification,
campaign imagery (hero model/bottles, London B&W, lab), create pages
khoa-hoc + cham-soc-toc-thua, menu Khoa học.
