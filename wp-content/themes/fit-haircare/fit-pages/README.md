# FIT Pages — non-commerce inner pages module

Self-contained module for every **non-shop** route of the active `fit-haircare`
theme: journal (kiến thức), article, archives, search, 404, about, contact,
ingredients, scent comparison, order tracking layout, legal pages and the
liệu trình landing template.

Ownership boundaries (read before integrating):

- This module owns **only** the new `fit-pages/` directory. No existing file
  was modified to build it.
- Excluded and untouched: `front-page.php`, `header.php` / `footer.php`,
  `template-parts/site-header.php` / `site-footer.php`, shop templates
  (`archive-product.php`, `single-product.php`, cart/checkout/account via
  `page.php`), global files (`functions.php`, `assets/css/theme.css`,
  `assets/js/*`). The journal-hub refresh makes one rollback-safe exception:
  `fit_journal_photo()` in `functions.php` emits intrinsic image dimensions
  and priority metadata, while the legacy `template-parts/journal.php`
  fallback eager-loads only its first listing image.
- `fit/hair-quiz`, `fit/ritual`, `fit/faq`, `fit/faq-item` are owned and
  registered by the interactive module
  (`inc/fit-interactions/bootstrap.php`, commit `48b81d7`). FIT Pages
  **never registers them** — templates and patterns only insert the blocks.
  Test-only fallback renders live in `tests/fixture.php` and are never
  registered in production (see `tests/registration-check.txt`).

Base checked before editing: this worktree started clean at
`7437a5e5f9fade05b9e083c03f29e113133883a5`, identical to `origin/main`.
Sibling worktrees (home `e847920`, shop `5dc334d`, interactive `48b81d7`)
were read, not modified.

## Lead integration (two lines, reversible)

In the theme `functions.php`, after the existing `inc/` requires and after
the interactive module (order does not matter for blocks — FIT Pages
registers none of them — but keep the interactive require first for clarity):

```php
require_once FIT_HAIRCARE_DIR . 'inc/fit-interactions/bootstrap.php';
require_once FIT_HAIRCARE_DIR . 'fit-pages/bootstrap.php';
```

That is the whole integration. Activation is promptless: with the require
present, the contexts in the matrix below render from `fit-pages/templates/`.
Without it, the original templates render byte-identical URLs, content and
SEO metadata, because nothing was rewritten in place.

Kill switches, most surgical first:

1. Remove/comment the `fit-pages/bootstrap.php` require (full rollback).
2. `add_filter( 'fit_pages_enabled', '__return_false' );` anywhere loaded
   after bootstrap (templates fall back, patterns stay registered).
3. `define( 'FIT_PAGES_DISABLE', true );` before the require.
4. Per page: pick “Default template” in the editor Page Attributes panel —
   slug routes (liên hệ, thành phần, etc.) still resolve by slug while the
   module is loaded; use switch 1–3 to restore those two as well.

No database migration is involved or needed: URLs, `post_content`, post
meta (SEO titles/descriptions, `_wp_page_template` assignments made by
editors) are read, never written, by this module. The Gutenberg block
templates under `block-templates/` are inert in the current classic theme;
they become active only if/when the lead migrates the theme to block
templates (which also needs `header`/`footer` template parts owned by the
header module).

## Coverage matrix

| Route (URL) | Was | Now (fit-pages/) | Blocks / forms preserved |
|---|---|---|---|
| `/` front page | `front-page.php` | **Excluded** (home module) | — |
| `/kien-thuc/` journal listing, incl. kiến thức nang tóc entry | `home.php` + `template-parts/journal.php` | `templates/fit-pages-home.php` (compact editorial hub: native journal search, category links, featured story, card grid, guided next steps; same excerpt/date/meta logic) | Pagination “Bài trước / Bài tiếp theo” |
| Article `/<slug>/` | `single.php` | `templates/fit-pages-article.php` | Breadcrumbs, category/date/read-time, excerpt, `fit_journal_photo()` cover, TOC aside + copy-link (`collection.js` contract kept), comments form, related query (3 posts), help band |
| Category/tag/date archives | `archive.php` | `templates/fit-pages-archive.php` | Archive title/description, `post-card` loop, pagination, empty state |
| Search posts `?s=` | `search.php` | `templates/fit-pages-search.php` | GET form `s`, journal grid |
| Search products `?s=&post_type=product` | `search.php` branch | same template, branch kept | Hidden `post_type=product`, `data-fit-product-grid`, shop-owned `product-card` part — **no separate product-search route** |
| 404 | `404.php` | `templates/fit-pages-404.php` | Copy, product search form (hidden `post_type=product`), shop/home actions |
| `/ve-fit/` (Giới thiệu; slug is `ve-fit`, never `/gioi-thieu/`) | `page.php` | `templates/fit-pages-page.php` | Editor content once (sentinel-verified), + `fit/ritual` and `fit/faq` with editable `fit/faq-item` children inserted after content when not already in the body |
| `/so-sanh/` | `page.php` | generic page template | Editor body untouched; aroma figure pair (Ginger/Oudwood) added as visual header |
| `/chon-san-pham/` | `page.php` | generic page template | Editor body + `fit/hair-quiz` (once) + `fit/ritual` |
| `/lien-he/` | `page-lien-he.php` (auto) and `template-contact.php` (duplicate) | `templates/fit-pages-contact.php` (slug-resolved, single source) | `fit_contact_details()` channels: tel/Zalo/Facebook/Instagram, address + MST, order-tracking link; editor body once; **no invented form** — channels only, as live today |
| `/thanh-phan/` | `page-thanh-phan.php` | `templates/fit-pages-ingredients.php` | Label-reading steps, per-step INCI notes, scents, warnings, 5-question FAQ, disclaimer — verbatim; editor body once below |
| `/lieu-trinh/` liệu trình | *does not exist today* — liệu trình is the homepage anchor `/#lieu-trinh` | `templates/fit-pages-ritual.php` ready (slug or editor-assigned) | `fit/hair-quiz` + `fit/ritual` + follicle teaser + `fit/faq`; no URL created by code |
| `/tra-cuu-don-hang/` | `page.php` commerce branch | generic page template (+ `fit-commerce-page` class) | `[woocommerce_order_tracking]` shortcode output is the body; form/styles preserved |
| Legal: `/giao-hang/`, `/chinh-sach-thanh-toan/`, `/doi-tra/`, `/bao-mat/`, `/chinh-sach-bao-mat/`, `/dieu-khoan/` | `page.php` (drafts per `tools/setup.php`) | generic page template | Draft body (“Chờ FIT xác nhận…”) rendered verbatim; contact signpost only — **no policy terms invented**, publish status untouched |
| Fallback `index.php` | `index.php` | Delegated (unchanged) | Rarely reachable; archives cover blog/category/tag/date |
| Shop: `/cua-hang/`, `/san-pham/*`, cart, checkout, account, product taxonomies | shop module | **Delegated untouched** (`fit_pages_is_commerce_context()`) | WooCommerce templates, prices and stock logic never replaced |

Content/SEO invariants verified by test (see Evidence): editor bodies for
`/ve-fit/`, `/lien-he/`, `/thanh-phan/` render exactly once (unique sentinel
per fixture body, counted in output HTML); no template emits `<title>` or
meta description (grep-clean; `inc/seo-fallback.php` untouched, Rank Math
remains metadata owner); no `/gioi-thieu/` string anywhere in the module.

## Templates, patterns, blocks

PHP templates (`templates/`, uniquely named `fit-pages-*`): `page`,
`contact`, `ingredients`, `ritual` (editor-selectable, announced via
`theme_page_templates`), plus hierarchy templates `article`, `home`,
`archive`, `search`, `404` served through `template_include`.

Gutenberg patterns (12, category `fit-pages`): `hero-fullbleed`, `quiz`,
`ritual`, `faq` (with editable `fit/faq-item` ×3 via
`fit_pages_faq_block_markup()`), `follicle-teaser`, `contact-channels`,
`ingredients`, `scent-compare`, `help-band`, `search-form`, `post-grid`,
`legal-note`. Dynamic URLs/contacts/prices come from theme helpers
(`fit_contact_details()`, `fit_group_product_url()`, `fit_shop_url()`) at
registration time — patterns contain no hard-coded prices or claims.

Gutenberg block templates (`block-templates/`, 9): `article`, `archive`,
`home`, `search`, `not-found`, `page`, `contact`, `ingredients`, `ritual`
— registered as `fit-pages/*` for a future block-theme migration.

Interactive blocks used where relevant: `fit/hair-quiz` (liệu trình and
chọn sản phẩm), `fit/ritual` (liệu trình, về FIT, chọn sản phẩm), `fit/faq`
+ `fit/faq-item` (same). Templates skip auto-insertion when the editor body
already contains the block, so nothing renders twice.

## Design system

From the supplied reference (deep-green photographic hero, gold CTA, ice-blue
science band, square editorial cards) — principles only, the mockup PNG is
not used as an asset:

- `--fp-green #082B25` (heroes, primary buttons), `--fp-cyan #D7C49E`
  (rules, focus on dark, progress — never body text on white),
  `--fp-ice #E2EBF0` (science/related bands), `--fp-gold #D7C49E` (hero CTA,
  text `#241A05`).
- Vietnamese sans throughout: self-hosted Be Vietnam Pro (existing theme
  fonts, `font-display: swap`).
- Square edges (`border-radius: 0`) scoped to `.fit-pages`; full-bleed
  photographic heroes and cover figures from real theme assets
  (`hero-serum-black.webp`, `follicle.webp`, `journal-*.webp`, `aroma-*.webp`,
  `ritual-*.webp`, `quiz-hairline.webp`).
- Measured contrast (WCAG): green/white 15.0, hero lead/green 12.22,
  green/ice 13.3, gold CTA 7.3, muted/white 6.8, cyan-on-green 6.62 (non-text).
- All rules scoped under `body.fit-pages` / `main.fit-pages` and loaded
  after `theme.css`, so header, footer, front page and shop keep their
  current skins. `fitx-*` blocks on inner pages are styled by the
  interactive module’s own CSS (same palette tokens).

## Evidence (tests/)

```sh
# Fixture server (isolated; stubs WordPress, runs the real templates)
php -S 127.0.0.1:8931 -t wp-content/themes/fit-haircare
#   → /fit-pages/tests/fixture.php?route=article|home|archive|search|
#     search-product|search-empty|404|contact|ingredients|ritual|
#     page-ve-fit|page-so-sanh|page-chon|page-legal|page-tracking
#   → /fit-pages/tests/fixture.php?validate=1   (saved as validate.json)

# Combined registration vs the real interactive module (48b81d7)
php fit-pages/tests/registration-check.php      # saved as registration-check.txt
#   PASS: 4 fit/* blocks owned by interactive module, exactly once;
#   12 patterns + 9 block templates; real fit/faq renders the 3 pages
#   questions from editable faq-item children; void quiz/ritual render.

# Browser/render audit (Playwright, Chromium)
python3 fit-pages/tests/render-check.py         # saved as results.json
```

Latest render run: **PASS, 0 failures, 0 warnings** — routes above at
360/390/768/1440 (no horizontal overflow), tap targets ≥24px (standalone
links/buttons ≥44px; in-sentence links exempt per WCAG 2.5.8), keyboard
flows (ritual tabs Arrow/Home/End with roving focus, quiz radios + steps +
result, article TOC/copy-link via existing `collection.js`), form contracts
(search branches, 404 product search, contact channels, order-tracking),
content-once sentinels, and reduced-motion (transitions ~0, quiz still
advances). `php -l` clean on every PHP file; `node --check` clean.

Screenshots (full-page JPG, fixture chrome — header/footer are stand-ins):
`tests/screenshots/{route}-{390,1440}.jpg` for article, home, archive,
search, contact, ingredients, ritual, page-ve-fit, 404.

## Known gaps / lead follow-ups

- No WordPress install ships with this repo, so evidence is fixture-based:
  templates execute against stubs + real theme helpers, and block renders
  were verified against the real interactive code (48b81d7). The lead should
  still smoke-test in a staging editor (pattern insertion, template
  dropdown, Rank Math titles) before production.
- `/lieu-trinh/` has no page today; creating one and assigning
  “FIT Pages — Liệu trình” is an editorial decision. The header/footer
  “Liệu trình” links point at `/#lieu-trinh` (excluded files, home module).
- Legal pages stay drafts until FIT approves official copy; this module
  deliberately adds no shipping/payment/returns terms.
- Fixture header/footer are simplified stand-ins (real ones excluded);
  screenshot top/bottom bars are not production chrome.
- Related-posts grid shows the theme’s fixed 3-column layout; with only
  two related fixture posts one column is empty (real sites with ≥3 related
  posts are unaffected).

