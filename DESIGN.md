# FIT Haircare Vietnam — DESIGN.md

Version: 1.0 · Proposed design system · 2026-12-19

## 1. Purpose and authority

Single source of truth for visual design, Gutenberg components and art direction for https://fithaircare.vn/. Apply to all new and revised pages. Reference https://fithaircare.co.uk/ for verified product information and brand DNA; https://myritual.qodeinteractive.com/ for layout inspiration only. This is a proposed Vietnamese-market identity, not an official UK brand guideline. Verify product names, packaging, ingredients and claims before publication.

## 2. Brand DNA

**Scientific Luxury — Natural Performance.** Premium, masculine, professional, restrained, credible and modern. Primary audience: adult men seeking hair and scalp care. Science first; nature as support; luxury through restraint; performance through credibility. Prioritize hair/scalp concerns, verified formulas, routines and product education over fragrance. Never imply medical treatment, regrowth or clinical proof without appropriate evidence and authorization.

## 3. Global color tokens

| Token | HEX | Role |
|---|---|---|
| primary | #082B25 | Deep Emerald, header and identity |
| black | #101416 | Carbon Black, text and footer |
| green | #276A5B | Botanical accent |
| silver | #BFC6CB | Platinum details |
| ivory | #F5F5F2 | Main background |
| white | #FFFFFF | Surfaces |
| gold | #D7C49E | Champagne CTA |
| muted | #626B70 | Secondary text |
| border | #DFE3E2 | Dividers |
| science | #E2EBF0 | Educational sections |
| gold-hover | #C5A06A | CTA hover |

Suggested distribution: 55% white/ivory, 20% emerald, 15% carbon, 5% silver, 5% gold. Not a rigid rule. Avoid bright orange, pink, neon green, excessive gradients and gold decoration. Keep header consistent across product themes.

## 4. Collection palettes

All collection colors are proposed campaign colors, not verified packaging colors. Confirm official product range before assigning themes.

| Collection | Dark | Deep | Accent | Highlight | Light |
|---|---|---|---|---|---|
| Phyto Boost — Botanical Emerald | #061E19 | #103C32 | #276A5B | #78A69A | #DFEAE4 |
| Keep-Thick — Scientific Blue | #101F30 | #203B53 | #47738F | #93B5C8 | #E2EBF0 |
| Active Ginger — Refined Amber | #251D16 | #503A29 | #93643D | #C5A06A | #EDE0CC |
| Active Oud Wood — Smoky Wood | #191918 | #34312D | #61594B | #9B907B | #DED9D0 |

Emerald: cool botanical atmosphere. Blue: steel, water and restrained molecular imagery. Ginger: walnut and bronze, subtle ginger details, no saturated orange. Oud Wood: charcoal and muted timber, only use ingredient imagery consistent with verified product information. Science editorial: white, ice blue and platinum.

## 5. Typography and layout

- Headings: Manrope; body: Be Vietnam Pro; fallback: Inter, system sans-serif. Verify Vietnamese glyphs and font licensing; use WOFF2 and minimal weights.
- Desktop H1 48–64px, H2 32–44px, H3 22–28px; mobile H1 30–38px. Body 16–18px, line height 1.6–1.8. Use clamp() and avoid fixed-height text containers.
- Container 1320px max; reading width 760px; responsive gutters 16–32px. 8px spacing grid; section padding 80–120px desktop, 40–64px mobile.
- Minimal corner radii (4px buttons, 8px cards), subtle borders and shadows. Avoid generic SaaS cards and visual clutter.
- Primary CTA: gold background, carbon text; hover gold-hover. Secondary: transparent with emerald border/text; white on dark sections. Visible keyboard focus and minimum 44px recommended touch targets. Check WCAG 2.2 AA contrast for every actual pairing.

## 6. Photography and campaign system

High-end commercial photography: wet slate rocks, shallow reflective water, controlled cinematic lighting, fine mist, realistic shadows and metallic reflections. Keep the original bottle shape, pump, proportions, logo, label, typography and volume intact. Use original product photos for compositing if generation distorts packaging. Adult male models, natural skin and hair, restrained black or charcoal clothing. No misleading before/after imagery.

Desktop hero: approximately 16:9, left 40–45% quiet negative space for live HTML copy, right 55–60% product/model. Never overlap text and bottle. Mobile: separately composed 4:5 or 3:4 assets; avoid cutting off pumps and labels. Keep consistent slide heights, accessible controls, pause controls for autoplay, and respect reduced motion. No text baked into campaign assets.

| Slide | Theme | Proposed headline | CTA |
|---|---|---|---|
| Phyto Boost | Emerald | Chăm sóc tóc từ gốc | Khám phá liệu trình |
| Keep-Thick | Blue | Chăm sóc chuyên sâu cho tóc thưa | Khám phá Keep-Thick |
| Active Ginger | Amber | Khởi đầu từ một da đầu khỏe mạnh | Khám phá Active Shampoo |
| Active Oud Wood | Smoky Wood | Nâng tầm chăm sóc tóc mỗi ngày | Khám phá sản phẩm |
| FIT Science | Platinum Blue | Khoa học đằng sau mái tóc khỏe | Khám phá công thức FIT |

Review all copy against verified product information.

### Reusable image prompt

Premium men's haircare campaign photograph, wide 16:9 cinematic composition, dark wet slate rocks, shallow reflective water, subtle atmospheric mist. Use the supplied original FIT product photograph as the exact packaging reference. Preserve bottle, pump, label and proportions. Product on the right, left 45% dark quiet negative space for website headline. Use the collection-specific palette and controlled backlighting. Photorealistic contact shadows and metallic reflections. Ingredient details are subtle and verified. No text overlays, invented logos, distorted packaging, neon colors or misleading clinical imagery. Generate a separate mobile composition.

## 7. Page architecture

Header: sticky emerald, original FIT logo, Sản phẩm / Liệu trình / Khoa học / Kiến thức / Về FIT / Liên hệ, search, account and cart. Responsive mobile navigation. Footer: carbon, accessible links and verified contact details.

Homepage order: hero; value proposition; shop by concern; featured care products; hair/scalp questionnaire (non-diagnostic); routine recommendations; three-step routine; daily care; science; ingredients; scalp and follicle education; verified reviews; comparison; articles; FAQ; final CTA; footer.

Shop/category: clear filters, product grid, consistent image ratios, accurate prices and availability. PDP: gallery, product name, price, benefits, suitable concerns, verified ingredients, usage, routine, related products, comparison, verified reviews, FAQ, delivery/returns and mobile sticky purchase bar. Science and blog: light editorial layout, citations where appropriate, reading progress, accessible diagrams, related content. About/contact: verified brand story and contact details. Cart/checkout: consistent visual styles; preserve functional behavior.

## 8. Gutenberg implementation

WordPress + WooCommerce + native Gutenberg; no Elementor. Use theme.json global settings/styles, reusable patterns and custom blocks only where necessary. Centralize tokens; no scattered page-specific hardcoded colors. Maintain existing theme architecture and avoid unnecessary plugins. Map collection palettes through scoped classes or block styles. Components: hero slider, product card/grid, concern selector, questionnaire, routine timeline, benefit/ingredient/science blocks, comparison table, verified testimonial, FAQ, article card, related products, CTA, breadcrumb, reading progress, sticky purchase bar, header/footer.

```css
:root {
  --fit-primary: #082B25;
  --fit-black: #101416;
  --fit-green: #276A5B;
  --fit-silver: #BFC6CB;
  --fit-ivory: #F5F5F2;
  --fit-white: #FFFFFF;
  --fit-gold: #D7C49E;
  --fit-text: var(--fit-black);
  --fit-text-muted: #626B70;
  --fit-background: var(--fit-ivory);
  --fit-surface: var(--fit-white);
  --fit-border: #DFE3E2;
  --fit-science-bg: #E2EBF0;
  --fit-cta: var(--fit-gold);
  --fit-cta-hover: #C5A06A;
  --fit-cta-text: var(--fit-black);
  --fit-container: 1320px;
  --fit-reading-width: 760px;
  --fit-radius-button: 4px;
  --fit-radius-card: 8px;
  --fit-space-unit: 8px;
  --fit-motion: 180ms;
}
.fit-theme-phyto { --fit-collection-dark:#061E19; --fit-collection-deep:#103C32; --fit-collection-accent:#276A5B; --fit-collection-highlight:#78A69A; --fit-collection-light:#DFEAE4; }
.fit-theme-keep { --fit-collection-dark:#101F30; --fit-collection-deep:#203B53; --fit-collection-accent:#47738F; --fit-collection-highlight:#93B5C8; --fit-collection-light:#E2EBF0; }
.fit-theme-ginger { --fit-collection-dark:#251D16; --fit-collection-deep:#503A29; --fit-collection-accent:#93643D; --fit-collection-highlight:#C5A06A; --fit-collection-light:#EDE0CC; }
.fit-theme-oud { --fit-collection-dark:#191918; --fit-collection-deep:#34312D; --fit-collection-accent:#61594B; --fit-collection-highlight:#9B907B; --fit-collection-light:#DED9D0; }
```

## 9. SEO, accessibility and performance

Semantic HTML, appropriate H1, logical headings, canonical URLs, descriptive alt text, accurate Product/Breadcrumb/Article schema where applicable. Preserve existing URLs and metadata unless justified. GEO/AI search: clear entity names, factual answers, verified references and useful structured content. WebP/AVIF, responsive srcset, explicit image dimensions, first hero prioritized, lazy-load below fold. Targets at p75: LCP ≤2.5s, CLS ≤0.1, INP ≤200ms. Keyboard navigation, visible focus, accessible forms and reduced motion. Do not fabricate reviews, ratings, certifications or medical claims.

## 10. Release and QA checklist

- [ ] Verify UK product range, packaging, claims and assets.
- [ ] Capture before screenshots on desktop and mobile.
- [ ] Back up affected files/data and prepare rollback.
- [ ] Implement global tokens and reusable blocks on staging or isolated preview.
- [ ] Verify 360/390/768/1024/1440px layouts, no overflow or text/product overlap.
- [ ] Check contrast, focus, navigation, search, slider and questionnaire.
- [ ] Test WooCommerce variations and cart; review checkout without a real order.
- [ ] Check SEO, broken links, image optimization and performance.
- [ ] Capture after screenshots and record changes, blockers and evidence.
- [ ] Deploy only within established owner release policy; verify live and record rollback reference.

Low-risk UI/content changes may be released after testing and verification under the established policy. Checkout logic, payments, customer data, accounts, permissions, DNS, infrastructure and broad changes require separate authorization. Do not mark work complete without visual evidence. No deployment is performed by this document.

## 11. Governance

Keep this file at repository root. Agents must read it before editing UI, document deviations and update tokens centrally. Proposed companion files: docs/brand/BRAND-DNA.md, COLOR-SYSTEM.md, ART-DIRECTION.md, IMAGE-GENERATION-PROMPTS.md, COMPONENT-GUIDELINES.md; design/design-tokens.json; reports/visual-qa-report.md and before/after screenshots. Do not treat these companion files as already created.

Open verification: official FIT UK brand guidelines, exact packaging/collection naming, product claims and asset rights. All HEX values, typography, ratios, headlines and breakpoints in this document are proposed design decisions for FIT Vietnam.
