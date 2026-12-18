# FIT Haircare Vietnam — Art Direction

> Status: **Proposed** (DESIGN.md §6). Prompts: `IMAGE-GENERATION-PROMPTS.md`. No text baked into campaign assets — copy is live HTML.

## Look

High-end commercial photography: wet slate rocks, shallow reflective water, controlled cinematic lighting, fine mist, realistic contact shadows, metallic reflections. Restrained, masculine, premium. Collection atmosphere shifts hue only (emerald / steel-blue / walnut-bronze / charcoal-timber — `PRODUCT-COLOR-SYSTEM.md`); set, light and grade stay consistent so the range reads as one brand.

## Hero system

| | Desktop | Mobile |
|---|---|---|
| Ratio | ~16:9 | 4:5 (or 3:4), **separately composed** — never a center crop |
| Composition | Left 40–45% quiet dark negative space (live HTML headline/CTA); right 55–60% product/model | Product upper/center, copy zone kept clear; pump + full label in frame |
| Rules | Text never overlaps bottle; consistent slide heights | No cut-off pumps/labels; test at 360/390px |

Slider: accessible controls (labels, keyboard), pause control for autoplay, respect `prefers-reduced-motion`, first hero prioritized (LCP), WebP/AVIF + srcset + explicit dimensions.

Proposed slides (copy to verify against product info): Phyto Boost "Chăm sóc tóc từ gốc" · Keep-Thick "Chăm sóc chuyên sâu cho tóc thưa" · Active Ginger "Khởi đầu từ một da đầu khỏe mạnh" · Active Oud Wood "Nâng tầm chăm sóc tóc mỗi ngày" · FIT Science "Khoa học đằng sau mái tóc khỏe".

## Model direction

Adult male models, natural skin and hair (no retouched-to-plastic, no exaggerated density), restrained black/charcoal clothing, calm confident expression, grooming-realistic settings. Diversity appropriate to the Vietnamese market. **No misleading before/after imagery**, no clinical/medical props implying treatment, no borrowed celebrity likeness.

## Packaging accuracy (hard rules)

1. Original bottle shape, pump, proportions, logo, label, typography and volume stay **exactly** as the supplied original product photo.
2. If generation distorts any of the above → composite the original product photo onto the generated/photographed set. Distorted packaging never ships.
3. Never invent labels, logos, variants, sizes or ingredient imagery inconsistent with verified product information (esp. Oud/Ginger ingredient props).
4. Check at 100% zoom: label text legibility, pump geometry, reflections consistent with light direction, contact shadow present.

## Supporting imagery

- Product cards: consistent ratio/background across grid, accurate color, no theme recoloring of the pack.
- Science/editorial: white, ice blue `#E2EBF0`, platinum; accessible diagrams with text alternatives.
- Ingredient visuals: subtle, verified ingredients only; label as illustrative where appropriate.
- Alt text: descriptive, in Vietnamese, no keyword stuffing; decorative images `alt=""`.
