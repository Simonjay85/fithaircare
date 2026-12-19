# FIT Interactions — Gutenberg blocks module

Self-contained module owned by the `fit365-interactive` workstream. The lead
integrates it with one line; no other file in this module needs theme edits.

## Integration (lead)

Add after the existing `inc/` requires in `wp-content/themes/fit-haircare/functions.php`:

```php
require_once FIT_HAIRCARE_DIR . 'inc/fit-interactions/bootstrap.php';
```

That registers the `FIT Interactions` block category and four dynamic blocks,
plus frontend/editor assets (enqueued only when a block renders):

| Block | What it does |
| --- | --- |
| `fit/hair-quiz` | 3-step illustrated quiz (location / severity / scalp), progress bar + step text, validation (Tiếp tục disabled + `role=alert` guidance), Quay lại, Làm lại từ đầu. Personalized non-medical outcomes (duo / serum / trio) with real WooCommerce product links via `fit_group_product_url()`. No tracking, no storage, no network calls. |
| `fit/ritual` | Gội / Xả / Dưỡng tabs (APG pattern: arrows, Home/End, roving tabindex). Defaults to **Dưỡng**. Each panel shows the real ritual photo, usage guide list, and a working “Xem hướng dẫn” link to the product. |
| `fit/faq` | Accessible accordion (single-open, `aria-expanded`/`role=region`, arrow-key navigation). Heading/intro/contact editable in the editor. |
| `fit/faq-item` | Inner block for `fit/faq`: question (RichText) + answer InnerBlocks. |

Editor support: quiz/ritual preview via ServerSideRender with inspector fields
(heading, intro, step questions, default tab); FAQ is edited natively with
InnerBlocks in the canvas. To replace the hardcoded homepage sections, swap the
`front-page.php` quiz / steps / FAQ markup for these blocks — outcomes, tab
order and FAQ copy already match the current homepage content.

Without WooCommerce the module still renders: product links fall back to the
shop page, names to the published defaults, and prices are never invented
(they only render when WooCommerce returns `get_price_html()`).

## Design tokens

Deep green `#002D23`, cyan `#00BFC5`, ice blue `#E2F4FF`, warm gold
`#C9A45C` (dark text on gold), Be Vietnam Pro inherited from the theme,
square edges, full-bleed photo panels. Motion respects
`prefers-reduced-motion`; no-JS fallbacks show every step/panel/answer.

## Tests (isolated fixture — no WordPress needed)

Requires PHP 8 and Python Playwright + Chromium.

```sh
php tests/registration-test.php    # block/asset registration + render smoke (WP stubs)
python3 tests/browser-test.py      # keyboard/touch/branches at 360/390/768/1440,
                                   # overflow, reduced motion, no-tracking assertion
php -l bootstrap.php blocks/*/render.php tests/*.php
node --check assets/js/fit-interactions.js assets/js/fit-interactions-editor.js
```

`tests/fixture.php` renders all three blocks with stubbed catalog helpers;
serve the repo root with `php -S 127.0.0.1:8137 -t <repo>` and open
`/wp-content/themes/fit-haircare/inc/fit-interactions/tests/fixture.php`.
Screenshots land in `tests/screenshots/`.

## Known gaps

- Live Gutenberg canvas was validated by registration checks + JS syntax, not
  inside a running WordPress (none exists in this repo). Verify once in the
  lead's WP/staging environment after the one-line integration.
- `front-page.php` still contains the legacy hardcoded quiz/ritual/FAQ; the
  lead swaps them for these blocks (outside this module's ownership).
