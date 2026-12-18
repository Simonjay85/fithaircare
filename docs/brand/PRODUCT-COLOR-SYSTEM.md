# FIT Haircare Vietnam — Product / Collection Color System

> ⚠️ **Assignment caveat (read first):** All collection colors below are **proposed campaign colors, not verified packaging colors**. Collection names and product-to-collection assignment must be confirmed against the official FIT range (fithaircare.co.uk / official sources) before any theme is applied to a live product, category or campaign. Do not recolor packaging to match a theme. Board: `design/product-color-board.svg`.

## Palettes (DESIGN.md §4)

| Collection (proposed) | Theme | Dark | Deep | Accent | Highlight | Light |
|---|---|---|---|---|---|---|
| Phyto Boost | Botanical Emerald | `#061E19` | `#103C32` | `#276A5B` | `#78A69A` | `#DFEAE4` |
| Keep-Thick | Scientific Blue | `#101F30` | `#203B53` | `#47738F` | `#93B5C8` | `#E2EBF0` |
| Active Ginger | Refined Amber | `#251D16` | `#503A29` | `#93643D` | `#C5A06A` | `#EDE0CC` |
| Active Oud Wood | Smoky Wood | `#191918` | `#34312D` | `#61594B` | `#9B907B` | `#DED9D0` |

Atmospheres: Emerald = cool botanical. Blue = steel, water, restrained molecular imagery. Ginger = walnut + bronze, subtle ginger detail, **no saturated orange**. Oud = charcoal + muted timber; ingredient imagery only if consistent with verified product info. Science editorial = white / ice blue / platinum (master palette).

## Role mapping (per collection)

- **Dark** — hero background base, footer-adjacent dark bands.
- **Deep** — gradient/section depth, card-on-dark surfaces.
- **Accent** — links, icons, eyebrow text, active states (on light).
- **Highlight** — decorative detail, charts, borders on dark. **Not** white-text background.
- **Light** — tinted section/card background with carbon text.

Scoped classes (DESIGN.md §8): `.fit-theme-phyto`, `.fit-theme-keep`, `.fit-theme-ginger`, `.fit-theme-oud` set `--fit-collection-dark/deep/accent/highlight/light`. Header, primary CTA (gold) and footer (carbon) **never** re-theme.

## Contrast (computed, WCAG)

| Pair | Ratio | Use |
|---|---|---|
| White on Phyto dark `#061E19` / deep `#103C32` | 17.39 / 12.25 | ✅ hero text |
| White on Keep dark `#101F30` / deep `#203B53` | 16.66 / 11.59 | ✅ hero text |
| White on Keep accent `#47738F` | 5.10 | ✅ badges/buttons |
| White on Ginger dark `#251D16` / deep `#503A29` | 16.59 / 10.61 | ✅ hero text |
| White on Ginger accent `#93643D` | 5.08 | ✅ badges/buttons |
| White on Oud dark `#191918` / deep `#34312D` | 17.59 / 12.94 | ✅ hero text |
| White on Oud accent `#61594B` | 6.91 | ✅ badges/buttons |
| Carbon on Light tints (`#DFEAE4`/`#E2EBF0`/`#EDE0CC`/`#DED9D0`) | 15.02 / 15.33 / 14.23 / 13.18 | ✅ tinted sections |
| Carbon on Highlights (`#78A69A`/`#93B5C8`/`#9B907B`) | 6.81 / 8.54 / 5.88 | ✅ if text on highlight |
| White on Phyto highlight `#78A69A` | 2.72 | ❌ never |
| White on Keep highlight `#93B5C8` | 2.17 | ❌ never |

Ginger highlight `#C5A06A` = master gold-hover; carbon text on it = 7.60 ✅.

## Assignment workflow

1. Verify official range, exact collection/product names, packaging photos.
2. Map each SKU → collection in a reviewed table (owner sign-off); unmapped products use master palette only.
3. Apply theme class at section/page scope; QA contrast + header consistency (`DESIGN-QA-CHECKLIST.md`).
