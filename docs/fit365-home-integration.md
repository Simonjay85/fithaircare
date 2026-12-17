# FIT365 Home — Integration map (lead: homepage block theme)

Base: `7437a5e5f9fade05b9e083c03f29e113133883a5` on branch `Simonjay85/fit365-home`.
At handoff, local `main`, `origin/main` and this branch all pointed at that commit
(verified with `git rev-parse`); sibling worktrees `fit365-interactive`,
`fit365-pages`, `fit365-shop` started from the same base. No drift found.

## Route → template → owner

| Route / anchor | Block template source | Owner |
|---|---|---|
| Header (all block pages) | `parts/header.html` (site-logo, navigation, search, account + cart links) | Lead |
| `/` hero | Pattern `fit-haircare/home-hero` (`patterns/fit-home-hero.php`) | Lead |
| `/#lieu-trinh` quiz | Dynamic block `fit/hair-quiz` in template group shell | fit-interactions module |
| Follicle feature | Pattern `fit-haircare/home-follicle` (`patterns/fit-home-follicle.php`) | Lead |
| `/#quy-trinh` ritual | Dynamic block `fit/ritual` in template group shell | fit-interactions module |
| Product shelf | Dynamic block `fit/products` in template group shell | fit-shop module |
| FAQ | Dynamic block `fit/faq` in template group shell | Module TBD — see assumption below |
| Footer (all block pages) | `parts/footer.html` | Lead |
| All other routes | Existing classic PHP templates (`front-page.php` fallback, `single-product.php`, …) | Unchanged |

Template order in `templates/front-page.html` is fixed and validated:
hero → `fit/hair-quiz` → follicle → `fit/ritual` → `fit/products` → `fit/faq`.
Group shells own the `#lieu-trinh` / `#quy-trinh` anchors so hero/nav links
work regardless of each module's own attributes.

## Module contract

`functions.php` loads, in order, guarded by `file_exists`:

- `inc/fit-interactions/bootstrap.php` — committed `48b81d7` in
  fit365-interactive; registers `fit/hair-quiz`, `fit/ritual`, `fit/faq`
  (+ `fit/faq-item` inner block).
- `fit-pages/bootstrap.php` — theme-root module in fit365-pages (inner-page
  templates/patterns; not yet committed at time of writing).
- `fit-shop/bootstrap.php` — theme-root module in fit365-shop; registers
  `fit/products`. Note: shop commit `5dc334d` shipped this as a separate
  `fit-shop` theme, and the sibling worktree has the move into
  `fit-haircare/fit-shop/` staged (renames) but not yet committed; the
  loader path already matches the staged destination.

Missing files are skipped silently; the classic theme keeps working.
Cart contract: the header cart link carries `data-fit-open-cart` plus a
`.fit-cart-count` badge (same class/markup shape as
`fit_cart_count_markup()`), so the shop drawer's delegated click handler
and `fit:cart-updated` event flow work unchanged; the plain `/gio-hang/`
href remains the no-JS/no-dialog fallback.

Each module owns its block markup, assets and styles. Lead files only
reference block names; no prices, stock or claims are hardcoded in lead
files (validated by grep). Prices must render from WooCommerce at runtime.

## Files changed by lead

New: `theme.json`, `templates/front-page.html`, `parts/header.html`,
`parts/footer.html`, `patterns/fit-home-hero.php`,
`patterns/fit-home-follicle.php`, `assets/css/home.css`,
`assets/images/hero-campaign.webp`, `tests/fit365-home/*`, this doc.
Edited: `functions.php` (guarded requires, front-page `home.css` enqueue,
editor styles, pattern category, `fit_account_url()`, `user` icon),
`template-parts/site-header.php` (account link, parity with block header).

## Assets

- `assets/images/hero-campaign.webp`: copied byte-identical from the supplied
  Brand Kit `FIT-Brand-Kit/dna/media/campaign.webp` (MD5
  `be179475ef6b5e19af7a9b64e9b35623`, 1600×901). Editorial campaign art;
  packshot overlaid is the existing real `hero-serum-black.webp` asset.
- No other new imagery. Product/follicle/ritual images reuse existing theme
  assets already on the live homepage.

## Drift and known divergences

- Task palette (`#002D23`, `#00BFC5`, `#E2F4FF`) differs slightly from Brand
  DNA tokens (`#062820`, bright `#36C6C0`, ice `#E8F5FA`, gold `#DEC296`).
  Task hexes win for the block homepage; gold keeps the existing site token
  `#C9A45C` already used by the classic gold CTA.
- Hero CTA wording "Tìm liệu trình" follows the reference and the live
  homepage; Brand DNA suggests "Tìm quy trình phù hợp". One-word editor fix.
- `parts/footer.html` hardcodes contact URLs also defined in
  `fit_contact_details()` (classic PHP). If the phone/Zalo/social URLs
  change, update both or replace the part links with menu assignments.
- Footer product column links to `/cua-hang/?danh-muc=…` routes, not Woo
  permalinks (permalink slugs are data-driven). Editor can point them at
  real products once SKUs are confirmed.
- Block parts use root-relative URLs (`/`, `/cua-hang/`, …). A subdirectory
  install must rewrite them; patterns use `get_theme_file_uri()` and are safe.
- Header search is the core search block (always-visible compact form), not
  an icon toggle; account/cart are text links, not Woo
  customer-account/mini-cart blocks. Shop/interactive modules may upgrade.

## Tests (all must pass before merge)

```
php -l wp-content/themes/fit-haircare/functions.php wp-content/themes/fit-haircare/patterns/*.php
python3 wp-content/themes/fit-haircare/tests/fit365-home/validate_blocks.py
php     wp-content/themes/fit-haircare/tests/fit365-home/probe-patterns.php
php     wp-content/themes/fit-haircare/tests/fit365-home/bootstrap-harness.php wp-content/themes/fit-haircare --with-stubs
python3 wp-content/themes/fit-haircare/tests/fit365-home/qa.py   # 360/390/768/1440 + keyboard/touch/reduced-motion, writes evidence/*.png
```

Last run: all green. QA covers overflow, single H1, block order, ≥40px header
targets, mobile-nav tap + Escape refocus, Tab reachability, reduced-motion.
Screenshots: `wp-content/themes/fit-haircare/tests/fit365-home/evidence/`.

## Deployment and rollback

Deploy lead files together with the module bootstraps in one staging build:

1. Merge module branches (fit365-interactive/pages/shop) with this branch.
2. On staging, activate theme, check Site Editor templates resolve
   (header/footer parts, both patterns, four `fit/*` blocks registered).
3. Verify `/` at 360/390/768/1440, editor (no invalid blocks), cart/account/
   search routes, then production during the agreed window.
4. Rollback: delete `templates/front-page.html` (and optionally revert the
   `functions.php` enqueue). WordPress falls back to classic
   `front-page.php`; `parts/` and `patterns/` become inert. No DB migration
   is involved, so rollback needs no data repair.

## WordPress runtime verification (isolated Playground, 2026-12-18)

Disposable runtime outside the repo (WP Playground CLI, PHP 8.4, SQLite,
WooCommerce installed, static front page, real module snapshots:
interactions `48b81d7`, pages `d7c33eb`, shop `5dc334d` placed at the loader
paths). Reproduce with `/tmp/fit365-wp/sync-theme.sh` then
`/tmp/fit365-wp/start.sh --reset` (preview while the worker session runs:
http://127.0.0.1:9787/). QA scripts: `/tmp/fit365-wp/wp-qa.py` (26 checks),
`/tmp/fit365-wp/wp-editor-qa.py` (Gutenberg roundtrip). Screenshots:
`wp-content/themes/fit-haircare/tests/fit365-home/evidence/wp-*.png`.

Verified working in real WP: block template selected over classic
`front-page.php`; patterns resolve (explicit registration in `functions.php`);
editor + Site Editor roundtrip with zero block-validation errors after
matching saved markup (button class order, image `is-resized` + inline
style, cover dim 30); core/navigation mobile overlay (tap/Escape);
logo image fallback (site-logo block renders nothing without a custom
logo, so parts use the theme `logo.jpg` image block); hero packshot label
verified at full resolution ("KEEP-THICK with OXY-FIT-10" — no PHYTO BOOST
asset in lead-owned imagery); real quiz (3 steps to result), ritual tabs,
FAQ items (template now ships three editable `fit/faq-item` children),
products block empty-state fallback, search icon expand/submit via core
Interactivity API, cart contract (`data-fit-open-cart` + `.fit-cart-count`,
plain `/gio-hang/` href fallback when no dialog exists), no duplicate IDs,
no console errors, all same-origin header/footer/hero/ritual links 200.
Footer contacts are bound dynamically to `fit_contact_details()` via the
`fit/contact-details` block-bindings source (verified by temporarily
filtering phone/Zalo/socials in the isolated runtime: button `url`/`text`
and navigation-link `url` bindings all followed the filter).

Module defects found (not modified — owners notified via this map):

1. fit-shop: `FIT_SHOP_URI` always resolves to a sibling theme folder
   (`themes/fit-shop/`). Loaded as a module inside `fit-haircare/fit-shop/`
   its CSS/JS URLs 301 to HTML (browser SyntaxError, unstyled block).
   Test workaround only: copy the module into the Playground site's
   `themes/fit-shop/`. Fix: derive the URI from `FIT_SHOP_DIR` relative to
   the active template directory.
2. fit-pages: `fit_pages_template_key()` returns `home` for `is_home()`
   without an `! is_front_page()` guard, so with `show_on_front=posts` its
   `template_include` filter replaces the block front page with the classic
   journal home (evidence: `wp-pages-hijack-posts-front.png`). Workaround
   used in verification: static front page. Fix belongs in fit-pages.
3. fit-pages: block templates registered as `fit-pages/home` etc. without
   the `{stylesheet}//` prefix WP expects — repeated PHP notices in
   debug.log (352 during the test session). Non-fatal.
4. Pre-existing classic theme: `template-parts/site-header.php` calls
   `is_product()` unguarded — fatal when WooCommerce is inactive. The block
   homepage does not load that file; production runs WooCommerce.
5. Without Woo catalog data (fit-commerce plugin/products), quiz result and
   products blocks fall back to `/shop/` links and an empty-state message.
   Expected degradation; verify product-specific links once the catalog
   plugin is present.

## Actual gaps

- Staging still needs one pass for: custom-logo upload behaviour (parts use
  the fixed `logo.jpg` image, so a future Customizer logo will not replace
  it), subdirectory installs (root-relative URLs in parts), and product
  prices/links with the real WooCommerce catalog.
- Policy pages stay unpublished and unlinked from the block footer; classic
  footer policy links remain publish-gated via `fit_policy_links()`.
