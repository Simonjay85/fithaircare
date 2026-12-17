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

- `fit-interactions/bootstrap.php` (theme-relative)
- `fit-pages/bootstrap.php`
- `fit-shop/bootstrap.php`

Missing files are skipped silently; the classic theme keeps working.
Harness assumption (confirm at integration): fit-interactions registers
`fit/hair-quiz`, `fit/ritual`, `fit/faq`; fit-shop registers `fit/products`;
fit-pages ships page templates and no homepage block. If FAQ lives in
fit-pages instead, only the bootstrap file location changes — the template
block name stays `fit/faq`.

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

## Actual gaps

- No local WordPress in this worktree: core/navigation overlay behaviour,
  Columns-block packshot alignment and empty site-logo state are verified by
  markup/CSS and fixture emulation only — recheck on staging.
- Module markup/behaviour (quiz flow, ritual tabs, product prices, FAQ) is
  stubbed in the fixture; end-to-end behaviour depends on owning modules.
- Pattern registration relies on `Slug:` headers in pattern files; confirm
  slugs resolve in the editor inserter on staging.
