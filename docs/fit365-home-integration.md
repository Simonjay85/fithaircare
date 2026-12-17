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
| FAQ | Dynamic block `fit/faq` in template group shell | fit-interactions module |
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
- `fit-pages/bootstrap.php` — theme-root module from fit365-pages
  `d7c33eb`, integrated in-tree (inner-page templates/patterns).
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
- `parts/footer.html` contacts are bound dynamically to
  `fit_contact_details()` via the `fit/contact-details` block-bindings
  source (verified by filtering the source in the isolated runtime);
  no duplicated hardcoded URLs remain in the part.
- Footer product column links to `/cua-hang/?danh-muc=…` routes, not Woo
  permalinks (permalink slugs are data-driven). Editor can point them at
  real products once SKUs are confirmed.
- Block parts use root-relative URLs (`/`, `/cua-hang/`, …). A subdirectory
  install must rewrite them; patterns use `get_theme_file_uri()` and are safe.
- Header actions match the reference: compact icon-only search (core search
  block, button-only; expands via the core Interactivity API), account and
  cart SVG icon links with the shared `data-fit-open-cart` drawer contract.
  A single-result search redirects to the product page (module/core
  behaviour); documented, not a defect.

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

Deployable file manifest: [`docs/fit365-deploy-manifest.txt`](fit365-deploy-manifest.txt)
(163 files under `wp-content/themes/fit-haircare/`, tests/evidence excluded;
regenerate with the command in its header). Deploy exactly those files,
preserving directory structure.

1. Copy manifest files to staging `wp-content/themes/fit-haircare/`
   (backup the current theme folder first).
2. On staging, check Site Editor templates resolve (header/footer parts,
   both patterns, `fit/*` blocks registered) and `/` renders the block
   homepage.
3. Verify `/` at 360/390/768/1440, editor (no invalid blocks), cart/account/
   search routes, quiz outcomes, then production during the agreed window.
   Production prerequisites outside the theme: WooCommerce products
   `active-shampoo`, `active-conditioner`, `keep-thick`, `duo`, `trio`
   published (parent SKUs may be empty; variation SKUs per contract),
   vi_VN language packs, VN checkout defaults, a payment gateway (COD).
4. Rollback: restore the backed-up theme folder, or delete
   `templates/front-page.html` (and optionally revert the `functions.php`
   enqueue). WordPress falls back to classic `front-page.php`; `parts/`
   and `patterns/` become inert. No DB migration is involved, so rollback
   needs no data repair.

Local preview (disposable, outside repo): sync the theme with
`/tmp/fit365-wp/sync-theme.sh`, then `/tmp/fit365-wp/start.sh --reset`
(seed v4 in `/tmp/fit365-wp/blueprint.json` + `seed-products.php.txt`;
preview at http://127.0.0.1:9787/ while the session runs — macOS has no
`setsid`, so the preview stops when the worker session ends). Guest QA
scripts: `/tmp/fit365-wp/wp-guest-qa.py`, `wp-candidate-qa.py`,
`wp-quiz-outcomes.py` (all scroll the page and await `img.decode()` before
capturing screenshots so lazy ritual/card images are loaded).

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

Candidate assembly (2026-12-18): cherry-picked into this branch without
conflicts — interactions `48b81d7`, pages `d7c33eb`, shop `5dc334d` →
`d92bc53` (move) → `8f93ea5` (theme adaptation, incl. correct module-relative
`FIT_SHOP_URI`) → `5b871f3` (dead `get_template_part` filter removed) →
`8148466` (root `template-parts/product-card.php` delegation shim, +12 lines,
no conflict with lead files). Verified end-to-end in Playground with seeded
WooCommerce products (SKUs `FIT-KT-250`, `FIT-SH-GIN-250`, `FIT-SH-OUD-250`;
test prices/currency are disposable-runtime data): home products block
renders Woo prices/images and AJAX add-to-cart increments the badge by
exactly 1; `/shop/` and product search render the shop card once per product
(`.fs-product-card`, no legacy duplicates) through the delegation shim —
WP core `get_template_part()` has no path filter, so delegation in the root
part file is the working mechanism; cart drawer opens from the header
trigger and quantity changes fire `fit:cart-updated` exactly once with the
badge incrementing once; order-tracking page renders the Woo tracking form
exactly once and handles unknown orders gracefully (content seeded via REST
in the test runtime to simulate editor-owned page content); responsive
checks pass at 360/390/768/1440. Evidence:
`tests/fit365-home/evidence/wp-candidate-*.png`. Note: the Playground
auto-login shares one admin user, so the Woo cart persists across QA runs —
assert increments, not absolute counts. The disposable seed now uses VND
(seed v3); production currency/config stays out of scope for this branch.

Integration fixes applied on this branch (lead-owned assembly):

1. fit-shop (FIXED upstream in `8f93ea5`): `FIT_SHOP_URI` previously always
   resolved to a sibling theme folder (`themes/fit-shop/`), so CSS/JS 301ed
   to HTML when loaded as a module. The integrated tree already contains
   the fix (URI derived relative to the active template directory); no
   site-storage workaround is needed anymore.
2. fit-pages front-page priority (FIXED here): `fit_pages_template_key()`
   returned `home` for `is_home()` without an `! is_front_page()` guard, so
   with `show_on_front=posts` its `template_include` filter replaced the
   block front page with the classic journal home. Guard added; verified in
   real WP in both front modes (posts mode still serves the block homepage).
   The upstream fit365-pages branch still has the defect.
3. fit-pages template IDs (FIXED here): block templates were registered as
   `fit-pages/home` etc. without the `{stylesheet}//` prefix WP expects
   (352 PHP notices in an earlier debug.log). IDs now use
   `get_stylesheet() . '//' . $slug`; no such notices in the current log.
4. Classic header Woo guard (FIXED here): `template-parts/site-header.php`
   called `is_product()` unguarded — fatal when WooCommerce is inactive.
   Now wrapped in `function_exists( 'is_product' )`.
5. Quiz links resolve via the real WooCommerce permalink with a published
   slug fallback (FIXED here): production variable products carry empty
   parent SKUs, so SKU-only lookup missed them and quiz outcomes fell back
   to generic `/shop/`. `fit_catalog_product()` now falls back to the
   published product slug (`active-shampoo`, `active-conditioner`,
   `keep-thick`, `duo`, `trio`) after the SKU lookup (variation SKUs still
   resolve to their parent first). Verified in the disposable runtime with
   seed v4 (parent SKUs empty, production slugs): duo →
   `/product/duo/`, serum → `/product/keep-thick/`, trio → `/product/trio/`,
   all HTTP 200. The generic shop URL is now only used when a product is
   genuinely absent from the catalog.
6. Quiz duo scalp tip (FIXED here): the oily/normal scalp tips instructed
   serum use even when the outcome was the shampoo+conditioner duo.
   Tips are now outcome-aware; the duo variant describes the gội+xả routine
   with no serum instruction (verified by walking all three quiz paths).
7. fit-pages combined-load test (FIXED here): `tests/registration-check.php`
   now loads the integrated in-tree modules first (no sibling paths), stubs
   `get_theme_file_uri()`/`get_stylesheet()`, and expects the integrated
   block set (interactions 4 + shop `fit/products`, 12 pages patterns).
   Result: PASS. Lead harness (`bootstrap-harness.php`, both modes) also
   passes on the integrated tree.
8. Lead `assets/js/collection.js` stepper crash (FIXED here):
   `box.insertBefore(btn, input)` threw `NotFoundError` whenever the qty
   input was not a direct child of `.quantity` (cart drawer/table markup),
   aborting stepper init and logging a page error on cart flows. Replaced
   with `insertAdjacentElement('beforebegin'/'afterend')`, which is safe at
   any nesting depth. Candidate QA console check now passes.

Logged-out guest verification (2026-12-18, seed v3 — VND, vi_VN, Keep-Thick /
Ginger / Oudwood variable products with distinct local images, coming-soon
off): fresh guest context (no admin bar) — block homepage in both front
modes, no coming-soon banner, no white gap below the header, quiz untouched
at step 1, ritual defaults to Dưỡng, three real product cards with VND prices
and distinct loaded images, shop prices in VND, PDP scent switch updates
variation + image (AJAX), add-to-cart increments the badge by 1, cart drawer
opens and qty+/qty−/remove each move the badge exactly once with a single
`fit:cart-updated` event, checkout loads as guest and empty submit shows
validation errors with no order placed, tracking form renders once, no
horizontal overflow at 360/390/768/1440, no console errors. Evidence:
`tests/fit365-home/evidence/guest-*.png`. Disposable-runtime gaps (not theme
defects, fix in production config): WooCommerce UI strings remain partly
English until vi_VN packs load, checkout country/state default to US, and no
payment gateway is enabled in the seed ("no payment methods available"
notice) — production needs vi_VN, VN defaults and COD/bank transfer enabled.
Store currency in the disposable seed is VND with test-only prices; never
ship seed data.

Visual round (2026-12-18, seed v4): hero now has a single gold primary CTA
(secondary ghost button removed from the pattern); desktop packshot enlarged
(460px) and pulled down (−72px) so the bottle base sits on the rock ledge;
mobile hero shifts the campaign crop (object-position 38% 42%), deepens the
dim and adds a dark gradient text zone so the headline no longer crosses the
model's face. Quiz: the oversized aside photo is removed, progress + Back/
Next controls moved into the compact left column (JS now queries controls
from the quiz root), and the top-view scalp illustrations enlarged to 168px
with larger labels. Ritual, shop-card and PDP images use
`object-fit: contain` in 1/1 boxes so complete pump bottles render without
crop; QA scripts scroll through the page and await `img.decode()` before
every screenshot. Evidence: `tests/fit365-home/evidence/v2-*.png`.

Visual round 2 (2026-12-18, on `9f4cd7a` review): the mobile hero gradient
now lives on the full-bleed cover dim layer (no constrained-container
rectangle edge), the campaign crop is repositioned (66%) so the model's face
sits in the lower-right photo zone with the larger bottle grounded on the
rocks at lower-left, and desktop composition is unchanged. The homepage
`fit/products` instance now carries `{"limit":3}` so the shelf shows the
three featured singles (Keep-Thick, shampoo, conditioner) like the
reference; duo/trio combos remain on the shop archive and in quiz outcomes.
Quiz scalp illustrations were redrawn as restrained monochrome top views
(deep-green hair masses with fine texture strokes, sparse strokes for the
diffuse case). QA note: `img.decode()` in the settle helper is raced against
an 8s timeout — unbounded decode hangs the capture on this runtime.
Re-verified sequentially in the foreground on the final code: guest QA,
candidate QA, editor QA and homepage QA all PASS with 0 failures (quiz
links now resolve to `/product/duo/`, `/product/keep-thick/`,
`/product/trio/`). Evidence: `tests/fit365-home/evidence/v3-*.png` plus
refreshed `guest-*.png`.

Visual round 3 (2026-12-18): on mobile the hero is now an explicit stacked
composition — the campaign image is constrained to the lower 48% photo band
below the CTA (`top:auto; bottom:0; height:48%`), the text sits on solid
deep green with a short soft-blend seam over the photo top, the model's full
face is visible at right and the packshot grounded on the rocks at left; no
portrait behind the text and top padding compacted (40px/30px). Desktop is
unchanged. Quiz at ≤1024px: Back/Next + hint are relocated into the form
after the choices by JS (`placeControls()` on a matchMedia listener), so
visual order and keyboard/tab order both follow the options on mobile while
wide layouts keep the controls in the progress column. Captures at 360/390
confirm no text over the face (`evidence/v4-*.png`); guest, candidate,
editor and quiz-outcome suites re-run sequentially in the foreground all
PASS. Release archive: built from the committed tree with the deploy
manifest (tests/evidence excluded) into `/tmp/fit365-release-<short-sha>/`
containing the theme zip, `SHA256SUMS.txt` and `ROLLBACK.md`; rebuild with
`git ls-files wp-content/themes/fit-haircare | grep -vE '/tests/|tests/fit365-home'`
piped to `zip`, then `shasum -a 256` the archive.

## Live compatibility: fit-gutenberg + fit-commerce (post-merge review)

The merged release was rolled back on production after the live homepage
showed duplicated account/cart icons, a squeezed/wrapped nav and a
`TypeError` from the fit-gutenberg plugin at
`/wp-content/plugins/fit-gutenberg/dna/fit-dna.js:2:67`. Baseline
comparison: fit-gutenberg and fit-dna.js predate this PR; on the baseline
classic homepage (`7437a5e`) the plugin script finds no `[data-fit-quiz]`
root and stays idle, so the crash is a candidate-introduced collision, not
a pre-existing plugin fault. Root causes and scoped theme fixes:

1. Quiz attribute collision (FIXED): fit-dna.js binds every `[data-fit-quiz]`
   root and expects its own `.fit-dna-quiz-app` markup
   (`quiz.querySelector('.fit-dna-quiz-app')` → null → throw). The theme
   quiz root attribute is renamed to `data-fitx-quiz` (render + module JS
   init selector + browser-test). Plugin kept intact; its DNA quiz still
   works where used (verified on the plugin homepage template with the
   `[fit_dna_quiz]` shortcode: 3 steps → result, no page errors).
2. Duplicate header icons (FIXED): the production header template part
   (customised in Site Editor; the repo part has no Woo blocks) also
   carries `woocommerce/customer-account` and `woocommerce/mini-cart`
   blocks, duplicating the theme's account/cart links and squeezing the
   nav at mobile widths. Scoped CSS in `home.css` hides those two blocks
   inside `.fit-home-header` only (theme links own the cart-drawer
   contract); outside the header they are untouched, and the rule is a
   no-op if the part is later cleaned in the editor.
3. Runtime note (no theme change): with fit-commerce active as live, its
   component-stock validation returns 0 available for products not
   managing stock, so the disposable seed now enables managed stock
   (qty 50) on seed products; production catalog stock is managed by
   fit-commerce itself. Guest drawer qty+/−/remove verified against this
   validation (409 handled gracefully with a stock notice).

Re-verified with both plugins enabled (production copies mounted into the
disposable runtime, header part carrying the Woo blocks): guest QA,
candidate QA, editor QA, homepage QA and quiz-outcomes all PASS with no
console errors; screenshots `evidence/live-compat-*.png`.

## Actual gaps

- Staging still needs one pass for: custom-logo upload behaviour (parts use
  the fixed `logo.jpg` image, so a future Customizer logo will not replace
  it), subdirectory installs (root-relative URLs in parts), and product
  prices/links with the real WooCommerce catalog.
- Policy pages stay unpublished and unlinked from the block footer; classic
  footer policy links remain publish-gated via `fit_policy_links()`.
