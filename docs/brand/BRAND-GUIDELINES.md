# FIT Haircare Vietnam — Brand Guidelines (summary)

> Status: **Proposed**, 2026-12-19. Authority: `DESIGN.md` §1–11. Companion docs in `docs/brand/` expand each area; if they conflict with `DESIGN.md`, `DESIGN.md` wins and the deviation is documented.

## Identity

- Wordmark/logo: use the **original FIT logo** asset only — never redraw, recolor outside approved pairings, stretch, or add effects. (Asset rights: open verification.)
- Tagline (proposed): **Scientific Luxury — Natural Performance**.
- Clear space: ≥ height of the "F" around the logo; minimum digital width 96px (proposed — confirm with official asset).
- Logo on Deep Emerald `#082B25`, Carbon `#101416`, Ivory `#F5F5F2` or White only. Never on gold, photos with busy detail, or collection accent colors.

## Color (summary → `COLOR-SYSTEM.md`)

Master: primary `#082B25` · black `#101416` · botanical `#276A5B` · silver `#BFC6CB` · ivory `#F5F5F2` · white `#FFFFFF` · gold `#D7C49E` (CTA) · gold-hover `#C5A06A` · muted `#626B70` · border `#DFE3E2` · science `#E2EBF0`.
Distribution guide: 55% white/ivory · 20% emerald · 15% carbon · 5% silver · 5% gold (not rigid).
Collection themes are scoped campaign colors only (`PRODUCT-COLOR-SYSTEM.md`); header never re-themes.

## Typography (summary → `TYPOGRAPHY.md`)

Manrope (headings) / Be Vietnam Pro (body), fallback Inter → system sans. WOFF2, minimal weights, Vietnamese + Latin subsets. Fluid `clamp()` scale; body 16–18px / 1.6–1.8.

## Layout

Container 1320px · reading width 760px · gutters 16–32px · 8px spacing grid · section padding 80–120px desktop / 40–64px mobile · radius 4px buttons / 8px cards · subtle borders/shadows.

## Imagery (summary → `ART-DIRECTION.md`, `IMAGE-GENERATION-PROMPTS.md`)

High-end commercial photography; packaging preserved exactly (composite original product photos if generation distorts); desktop hero 16:9 with left 40–45% quiet space; mobile separately composed 4:5 (or 3:4); no text baked in; no misleading before/after.

## Components (summary → `COMPONENT-GUIDELINES.md`)

WordPress + WooCommerce + native Gutenberg (no Elementor). Tokens centralized in `theme.json` / CSS variables; no scattered hardcoded colors. Primary CTA gold/carbon; secondary emerald outline (white on dark). ≥44px touch targets, visible focus, WCAG 2.2 AA.

## Content rules

- No fabricated reviews, ratings, certifications, medical/regrowth/clinical claims.
- Prices, availability, ingredients, usage: accurate and verified at publish time.
- Semantic HTML, one H1, descriptive alt text, Product/Breadcrumb/Article schema where applicable; preserve existing URLs/metadata unless justified.

## Governance

Read `DESIGN.md` before any UI edit; update tokens centrally (`design/design-tokens.json` mirrors `DESIGN.md`); record deviations. Release per `DESIGN-QA-CHECKLIST.md`. Checkout/payments/customer-data/DNS/infrastructure changes need separate authorization.
