# FIT Haircare Vietnam — Component Guidelines

> Status: **Proposed** (DESIGN.md §5, §7–8). WordPress + WooCommerce + native Gutenberg, no Elementor. Tokens centralized (`theme.json` / CSS vars); scoped collection classes only. Radius 4px buttons / 8px cards; 8px spacing; ≥44px touch targets; visible focus; WCAG 2.2 AA; respect reduced motion (motion 180ms).

## Header / footer
Sticky emerald `#082B25`, original FIT logo, nav: Sản phẩm / Liệu trình / Khoa học / Kiến thức / Về FIT / Liên hệ + search, account, cart. Header identical across collection themes. Mobile nav: accessible toggle (`aria-expanded`), focus trap/return, ≥44px rows. Footer carbon `#101416`, silver/white links (10.72:1 / 18.52:1), verified contact details only.

## Buttons / CTA
- Primary: gold `#D7C49E` bg, carbon text (10.83:1), hover `#C5A06A` (7.60:1), radius 4px, padding ≥12×24px.
- Secondary: transparent, emerald border+text on light; white border+text on dark.
- One primary CTA per viewport region; label = action ("Khám phá liệu trình"), never "Click here". Focus: 2px outline, offset 2px. Disabled: muted + `aria-disabled`, not opacity-only.

## Cards (product / article / concern)
White surface on ivory, 1px border `#DFE3E2`, radius 8px, subtle shadow only. Product: consistent image ratio, name, accurate price/availability, concern tags; whole-card link must not swallow inner buttons (separate targets). No generic SaaS look: no rainbow icons, no floating badges unless verified (e.g. real sale). Article: image, category eyebrow, title H3, excerpt ≤2 lines.

## Hero slider
16:9 desktop / 4:5 mobile assets (`ART-DIRECTION.md`), live HTML copy in quiet zone, consistent heights, labelled prev/next + pause for autoplay, keyboard operable, reduced-motion = no autoplay. Never overlap text and bottle.

## FAQ
Native `<details>` or button+region pattern with `aria-expanded`; one H2 section title, questions H3; answers factual/verified, link to PDP/science where relevant. FAQ schema only if content matches visible text exactly.

## Routine / timeline
Numbered steps (01/02/03), step name, when/how verified usage, linked product. Horizontal desktop → vertical mobile; numbers in accent, text carbon. No invented regimen claims — mirror verified usage instructions.

## Ingredient / benefit / science blocks
Science ice `#E2EBF0` or white editorial; ingredient name + verified function + source where appropriate; illustrative imagery labelled. No clinical/medical implication without evidence + authorization.

## Comparison table
Real `<table>` with `<th scope>`, sticky first column on mobile or horizontal scroll with visible affordance; compare verified attributes only (size, routine step, suitable concern); highlight FIT column subtly (light tint), never disparage competitors with unverified claims.

## Questionnaire (non-diagnostic — hard rules)
- Purpose: concern/routine guidance only. **Never** diagnose conditions, assess severity medically, or promise outcomes/regrowth.
- Copy states this plainly (e.g. "Công cụ gợi ý liệu trình, không thay thế tư vấn y khoa" — final wording to verify/approve).
- Questions: hair/scalp concern, current routine, preferences. No health-history collection beyond need; no storing sensitive answers without consent/privacy basis.
- Results: suggested routine/products with "phù hợp để tham khảo" framing + link to PDPs; always offer "xem tất cả sản phẩm" escape. Accessible radio groups, progress indicator, back button, works without JS degradation path where feasible.

## Commerce
Shop: clear filters, consistent grid ratios, accurate price/stock. PDP: gallery, name, price, benefits, suitable concerns, verified ingredients, usage, routine, related, comparison, verified reviews only, FAQ, delivery/returns, mobile sticky purchase bar (must not cover content/CTA; safe-area padding). Cart/checkout: restyle only — preserve functional behavior; logic/payment changes need separate authorization.
