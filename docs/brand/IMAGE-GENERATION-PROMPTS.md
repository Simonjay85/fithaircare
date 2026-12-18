# FIT Haircare Vietnam — Image Generation Prompts

> Status: **Proposed** (DESIGN.md §6). Always supply the **original product photograph** as packaging reference. If output distorts packaging → composite the original photo instead; distorted packs never ship. No text baked into assets. Ingredient props only where verified for that product.

## Base template (desktop hero, 16:9)

```
Premium men's haircare campaign photograph, wide 16:9 cinematic composition,
dark wet slate rocks, shallow reflective water, subtle atmospheric mist,
controlled cinematic backlighting, photorealistic contact shadows and metallic
reflections. Use the supplied original FIT product photograph as the exact
packaging reference: preserve bottle shape, pump, proportions, logo, label,
typography and volume exactly. Product on the right (55-60% of frame),
left 40-45% dark quiet negative space for website headline. {COLLECTION}
No text overlays, no invented logos or labels.
```

## Per-collection inserts `{COLLECTION}`

- **Phyto Boost (Botanical Emerald):** `Cool botanical emerald atmosphere (#061E19 to #103C32), deep green rim light, a few restrained wet green leaves at frame edge, fresh water droplets.`
- **Keep-Thick (Scientific Blue):** `Steel-blue atmosphere (#101F30 to #203B53), cool water and brushed steel surfaces, restrained abstract molecular light points in the far background, clinical-calm not medical.`
- **Active Ginger (Refined Amber):** `Warm walnut and bronze atmosphere (#251D16 to #503A29), amber backlight (#C5A06A), one subtle piece of fresh ginger root out of focus at frame edge [only if verified ingredient], no saturated orange.`
- **Active Oud Wood (Smoky Wood):** `Charcoal and muted timber atmosphere (#191918 to #34312D), soft smoke haze, dark wood grain surfaces [ingredient imagery only if consistent with verified product info].`
- **FIT Science (Platinum Blue):** `Bright science-editorial set, white and ice blue (#E2EBF0) with platinum silver details (#BFC6CB), clean laboratory-glass reflections, no medical props or claims imagery.`

## Mobile variant (4:5, separately composed)

```
Premium men's haircare campaign photograph, vertical 4:5 composition,
{set + palette as desktop}. Use the supplied original FIT product photograph
as the exact packaging reference: preserve bottle, pump, label and proportions.
Product centered in upper two-thirds, full pump and label in frame with margin,
lower third darker and quiet for headline/CTA overlay. Photorealistic shadows
and reflections. No text overlays, no invented logos or labels.
```
Generate mobile as its own composition — never crop the desktop hero.

## Model variant (add when model is briefed)

```
Adult male model, natural skin and hair, restrained black/charcoal clothing,
calm confident expression, product held or placed beside him without covering
the label. No exaggerated hair density, no before/after implication.
```

## Negative prompt (all generations)

```
distorted packaging, warped bottle, extra pump, missing pump, invented logo,
fake label text, gibberish typography, changed volume marking, neon colors,
bright orange, pink, oversaturated green, cartoon, CGI render look, plastic skin,
deformed hands, extra fingers, medical/clinical treatment scene, before-after
split, text overlay, watermark, busy background, clutter
```

## QA before use

100% zoom: label/logo/pump exact · reflections match light · contact shadow · negative-space zone truly quiet · mobile pump/label uncropped · export WebP/AVIF, srcset, explicit dimensions, descriptive Vietnamese alt text.
