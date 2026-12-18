# FIT Haircare Vietnam — Website Audit (Phase 1 Research)

Date: 2026-12-19 · Source of truth: `DESIGN.md` v1.0 (repo root)
Method: text fetch only (`browser.search` / `browser.open`, crawled 2026-12-18) for
fithaircare.co.uk, fithaircare.vn, myritual.qodeinteractive.com; plain file reading of the
local repo. **Amended 2026-12-19** with the official `FIT_Haircare_Catalogue_2027_VI.pdf`
(13 pp., Vietnamese, image-only PDF — pages rendered and read visually; §2A).
No live-browser visual inspection was performed, so colours, typography and
photography on external sites are **not visually verified** unless stated otherwise.
Claims below are paraphrased as officially stated by FIT UK / the catalogue; inclusion
is not endorsement and not clearance for use in Vietnam.

## 1. Executive summary

- FIT UK (`fithaircare.co.uk`, branded "FIT Skincare") currently lists **6 haircare
  products, all 250 ml**: Phyto Boost serum, Keep-Thick serum/treatment, Active Shampoo
  Ginger, Active Shampoo Oud Wood, Active Conditioner Ginger, Active Conditioner Oud Wood.
- **Catalogue-verified (2027 VI):** the official VN catalogue confirms the same **6
  products, all 250 ml, no prices printed** — two distinct serums (Phyto Boost,
  Keep-Thick), Active Shampoo Ginger/Oud, Active Conditioner Ginger/Oud; made in
  England, no SLS/parabens/strong preservatives, recyclable packaging, OXY-FIT-10;
  VN exclusive importer/distributor Genstone Beauty (`fitvn@genstone.vn`). See §2A.
- Vietnam sells a narrower, restructured range: 9 SKUs on 5 product pages per `PLAN.md`
  and `inc/catalog.php` — shampoo ×2 scents, conditioner ×2 scents, **one** serum, plus
  VN-only Duo/Trio bundles. **Keep-Thick has no separate VN product**, and the single VN
  serum carries SKU `FIT-KT-250` under slug `phyto-boost` — a naming/SKU conflation that
  must be resolved before any collection theming (DESIGN §4) is applied. The catalogue
  settles the *product* question (two distinct serums exist) but not the *store*
  question: the VN Woo catalog still has only one serum SKU, so which serum(s) VN
  actually stocks/prices remains an owner decision / implementation gap.
- Design tokens in code (`theme.json`, `assets/css/theme.css`) have already migrated to
  DESIGN.md emerald palette + Manrope/Be Vietnam Pro. `PLAN.md` still describes the old
  sapphire palette and single-font rule — stale documentation.
- Homepage structure in repo covers roughly half of DESIGN §7's prescribed order; hero
  slider (5 collection slides), value proposition, shop-by-concern, science, ingredients,
  reviews, comparison, articles and final CTA sections are absent.
- UK claims are strong (DHT blocking, growth stimulation, clinical percentages). None are
  verified for VN regulatory use; several UK pages contain internal inconsistencies
  (see §7) and must not be copied verbatim.

## 2. UK verified product range

Source for range/prices: https://fithaircare.co.uk/collections/all (6 products listed).

| Product (exact UK name) | Size | Price shown | Officially stated claims / actives (paraphrase) | Source |
|---|---|---|---|---|
| PHYTO BOOST - HAIR & SCALP HEALTH SERUM | 250 ML | £39.95 | Six actives; stated to improve scalp health (oil regulation, soothing, microbiome support), boost/extend growth cycle, improve strength/flexibility, thicken look/add volume. Actives: botanical glycogen, collagen, vitamin B5, ginger, hyaluronic acid, OXY-FIT-10. Apply morning & night, massage into scalp, twist cap. | https://fithaircare.co.uk/products/phyto-boost-250ml |
| KEEP-THICK | 250 ML | £39.95 | Stated to reduce hair loss, stimulate new growth, thicken/strengthen, improve scalp health, help prevent dandruff via moisturisation. Actives: *Laminaria digitata*, *Pelvetia canaliculata*, acetyl tetrapeptide-3 (stated DHT blocker), collagen, OXY-FIT-10. Morning & night. | https://fithaircare.co.uk/products/keep-thick?variant=3063043137 |
| ACTIVE SHAMPOO GINGER | 250 ML | £14.95 | Daily shampoo; stated clinically proven actives to strengthen, stimulate growth, reduce fallout; caffeine stated to block DHT; protects from pollution/sun; self-adjusts to hair type. Actives: B5, caffeine, maca root, ginger, OXY-FIT-10. | https://fithaircare.co.uk/products/active-shampoo?variant=3063044353 |
| ACTIVE SHAMPOO OUD WOOD | 250 ML | £14.95 | Same claims as Ginger variant; oud wood essential oil stated anti-inflammatory / circulation / healing. Actives: B5, caffeine, maca, oud wood, OXY-FIT-10. | https://fithaircare.co.uk/products/active-shampoo-oud-wood-250-ml?variant=40039877345363 |
| ACTIVE CONDITIONER GINGER | 250 ML | £17.45 | Stated to soften, strengthen, thicken, add shine/volume; caffeine DHT claim; stimulates new growth. Actives: hydrogenated wheat protein, keratin amino acids, B5, maca, caffeine, OXY-FIT-10. Leave 1–3 min. | https://fithaircare.co.uk/products/active-conditioner?variant=3063043713 |
| ACTIVE CONDITIONER OUD WOOD | 250 ML | £17.45 | Same benefit claims; adds oud wood essential oil claim. INCI differs from Ginger conditioner (see §7). | https://fithaircare.co.uk/products/active-conditioner-oud-wood-250-ml?variant=40257715601491 |

Packaging (as stated): every product page says "Twist cap to unlock/lock" — no pump is
mentioned on UK pages, which conflicts with DESIGN §6's pump-preservation language;
verify actual VN packaging. Badges on shampoo/conditioner/Keep-Thick pages: free UK
shipping, recyclable packaging, natural ingredients, SLS & paraben free (UK-market
statements; not verified for VN). Full INCI lists are published per product (URLs above).

Science page (https://fithaircare.co.uk/pages/the-science) names three proprietary
complexes: PhytoSpherix™ (botanical glycogen; "+6% hair density in 90 days" attributed to
a 90-day clinical study), Bioenergizer™ (pro-vitamin B5 + two brown seaweeds),
Seveov™ (maca extract; laboratory figures +93%/+169%/+36% vs control), plus OXY-FIT-10
(oxygen delivery / ATP support). Keep-Thick page cites a 90-day, 20-volunteer trichoscopy
study (+27% growth speed, +10% hair number) for a serum containing the two seaweeds.
Study reports, protocols and authorisation for VN use: **unverified**.

## 2A. Catalogue-verified range — FIT Catalogue 2027 (VI)

Source: `FIT_Haircare_Catalogue_2027_VI.pdf` (13 pages, Vietnamese; supplied by owner
2026-12-19). The catalogue lists **6 products, every one 250 ml, and no prices**.
Range-level statements: made in England; no SLS, parabens or strong preservatives;
recyclable packaging; OXY-FIT-10 oxygen-delivery system across the range. Vietnam
exclusive importer & distributor: **Genstone Beauty** (`fitvn@genstone.vn`, back page).
Actives/usage/study figures below are catalogue-stated, paraphrased — catalogue
inclusion is not VN advertising clearance.

| Product (catalogue name) | Size | Catalogue actives | Catalogue usage | Study figures (catalogue context) |
|---|---|---|---|---|
| Phyto Boost — Hair & Scalp Health Serum | 250 ml | PhytoSpherix™ glycogen (sweet corn), collagen, vitamin B5 (panthenol), ginger, hyaluronic acid, OXY-FIT-10 | Twist cap to open/lock; massage into scalp; morning & evening | 90-day clinical study of a serum with 0.5% PhytoSpherix™: +3% hair density at 45 days, +6% at 90 days (catalogue-stated; not a per-customer promise) |
| Keep-Thick (serum/treatment) | 250 ml | Bioenergizer™ brown seaweeds *Laminaria digitata* + *Pelvetia canaliculata*, Acetyl Tetrapeptide-3, collagen, OXY-FIT-10, caffeine, ginkgo | Twist cap; massage into scalp; morning & evening | Catalogue cites 90-day testing of a serum containing the two seaweeds (+10% density / +27% faster growth as printed); protocol/population not stated in catalogue |
| Active Shampoo Ginger | 250 ml | Seveov™ maca root extract, caffeine, vitamin B5, ginger, OXY-FIT-10 | Twist cap; massage into scalp, rinse; pair with Active Conditioner | Seveov™ laboratory data (below) |
| Active Shampoo Oud Wood | 250 ml | Seveov™ maca root, caffeine, vitamin B5, oud, OXY-FIT-10 | As Ginger variant | Seveov™ laboratory data (below) |
| Active Conditioner Ginger | 250 ml | Seveov™ maca root, caffeine, vitamin B5, keratin amino acids, hydrogenated wheat protein, ginger, OXY-FIT-10 | Twist cap; apply, leave 1–3 min, rinse; pair with Active Shampoo | Seveov™ laboratory data (below) |
| Active Conditioner Oud Wood | 250 ml | Seveov™ maca root, caffeine, vitamin B5, keratin amino acids, wheat protein, oud, OXY-FIT-10 | As Ginger variant | Seveov™ laboratory data (below) |

**Seveov™ figures — context required:** +93% growth vs control, +169% hair-bulb cell
proliferation, +36% protective-sheath cell proliferation are **laboratory/experimental
data over 8 days** (maca-extract test system, catalogue pp. 9/11), **not** measured
results on customers and not a customer promise. Any VN use must carry that context
and pass advertising-compliance review.

**Reconciliation vs UK list (§2):** exact match — same 6 products, same 250 ml size,
same two-serum structure, same headline actives (PhytoSpherix™ / Bioenergizer™ /
Seveov™ / OXY-FIT-10). Catalogue adds VN distributor identity and confirms
England manufacture + SLS/paraben-free + recyclable-packaging statements for the VN
market (previously UK-only badges, §2/§7.4). Catalogue prints **no prices**, so VN
prices remain WooCommerce/repo-sourced and unverified here (§7.8).

**Serum identity — updated:** the catalogue confirms Phyto Boost and Keep-Thick are
**two distinct serums** with different actives (PhytoSpherix™ glycogen vs
Bioenergizer™ seaweeds + Acetyl Tetrapeptide-3); neither is a relabel of the other.
The VN Woo catalog nevertheless still carries **one** serum SKU (`FIT-KT-250`, slug
`phyto-boost`). That is now an implementation gap / owner decision — add Keep-Thick
as its own SKU (and confirm which serum `FIT-KT-250` physically is), or consciously
stock one serum and fix its SKU/slug/copy to match — not a product-identity unknown.

**Mockup names rejected:** design-mockup inventions (e.g. "Scalp Cleanse",
"Density Serum", "Scalp Repair") and non-250 ml sizes (60/100/300 ml) and any
mockup prices do **not** appear in the catalogue and must not be used. Phase 3
prototypes were checked against this section (2026-12-19): no invented names/sizes
were present; 250 ml, catalogue actives, study context and the Genstone Beauty
distributor line were added where products are shown.

## 3. UK brand analysis

- Positioning: "High-Tech, Natural Solutions" (site title, under FIT Skincare master
  brand); homepage lines "Good hair and scalp care starts here", "Care that goes deeper",
  "Backed by science. Loved by your roots", "Get to the root of it" (education articles:
  scalp health, GLP-1 & thinning, scalp microbiome, growth cycle, hair loss & mental
  health). Science + nature duality matches DESIGN §2 "Scientific Luxury — Natural
  Performance", though UK tone is more direct/clinical-claim-led than DESIGN's restraint.
- Structure observed: hero video, featured Keep-Thick, Phyto Boost feature block,
  education articles, science section. Shopify storefront (`/collections/all`, `/products/…`).
- Photography/typography/colours: **not visually verified** (text fetch only). Image
  filenames indicate studio product renders (`FIT_Renders_…_Camera.jpg`) and campaign
  PNGs; no colour or font claims are made here. A visual pass is still required.
- Audience: hair/scalp concerns and thinning; gender targeting not explicit in fetched
  homepage text (terms page mentions men's & women's grooming) — DESIGN §2's adult-male
  primary audience is a VN positioning decision, not confirmed UK positioning.

## 4. Vietnam current state

Live site (text fetch, https://fithaircare.vn/): hero campaign image, 3-step questionnaire
("Tìm liệu trình phù hợp"), follicle education teaser (with an honest disclaimer that the
illustration is not efficacy evidence), three-step routine, Phyto Boost serum panel, FAQ
teaser. The fetch also surfaced "Chưa có sản phẩm phù hợp" (no suitable product) in the
products area — possibly a fetch/JS artefact or a real empty state; **verify live**.
`PLAN.md` (17/12/2026): store officially opened 17/12/2026, COD, shipping 30.000đ / free
from 1.000.000đ, placeholder stock 999/SKU, five policy pages still draft and unlinked
from footer, bank transfer awaiting account details.

Repo (`wp-content/themes/fit-haircare`, custom theme v2.0.0, WooCommerce; plugins
`fit-commerce`, `fit-motohub-connector`; `docs/` incl. audit-2026-12-17, redesign-v2
screenshots, reference/, seo/; `design/design-tokens.json` present):

- Catalog contract (`inc/catalog.php`): shampoo `FIT-SH-GIN-250`/`FIT-SH-OUD-250`,
  conditioner `FIT-CO-GIN-250`/`FIT-CO-OUD-250`, serum `FIT-KT-250` (slug `phyto-boost`),
  duo `FIT-DUO-GIN/OUD`, trio `FIT-TRIO-GIN/OUD` = 9 SKUs / 5 product pages.
- Homepage (`front-page.php`): hero (single serum image, H1 "Chăm sóc tóc thưa ở nam
  giới") → quiz → follicle article teaser → 3-step routine tabs → 3 product cards
  (Phyto Boost, Active Shampoo Ginger, Active Shampoo "Oudwood") → FAQ (3 questions).
- Header (`template-parts/site-header.php`): Sản phẩm (mega menu by category/scent/
  collection), Liệu trình, Kiến thức, Về FIT; search, account, cart; mobile menu with
  phone/Zalo and category links. No Khoa học or Liên hệ in desktop nav.
- Tokens: `theme.json` palette and `theme.css` `:root` already carry DESIGN §3 values
  (primary #082B25, gold #D7C49E, ivory #F5F5F2, science #E2EBF0…), Manrope headings +
  Be Vietnam Pro body (self-hosted WOFF2, Vietnamese subsets), container 1320px, reading
  width 760px, button radius 4px, gold CTA. Legacy token names remain remapped
  (`--fit-sapphire`, `--fit-green` = dark primary, `--fit-botanical` = DESIGN green) —
  a documented but confusing aliasing layer.
- Live-vs-main divergence caveat: live site is dark green while main tokens are now
  emerald (palette migrated in code, commit c0f3fe4 per brief); there is no git checkout
  on the VPS and deploys are surgical file copies via SSH by the SSH holder. Nothing in
  this audit was deployed or pushed.

## 5. Reference: MyRitual (layout inspiration only)

https://myritual.qodeinteractive.com/ (Qode organic-cosmetics shop theme demo; fetched
copy is lorem ipsum — do not reuse content). Useful structural patterns only: best-sellers
grid high on page, ingredient-story blocks, testimonial strip, blog cards, category tiles,
newsletter block, service badges (shipping/returns/tracking). Its soft organic/feminine
art direction conflicts with DESIGN §2 masculine scientific luxury; borrow section
rhythm and grid discipline, not palette, typography or claims style ("paraben free *
cruelty free * organic" marquee is unverified for FIT).

## 6. Gap analysis vs DESIGN.md

| Area | DESIGN.md | Current state | Gap |
|---|---|---|---|
| Palette/fonts (§3, §5) | Emerald/carbon/gold; Manrope + Be Vietnam Pro | Migrated in `theme.json` + `theme.css`; legacy aliases remain | Mostly closed in code; live divergence + stale `PLAN.md` (sapphire, single font) |
| Collection themes (§4) | 4 scoped palettes (Phyto/Keep-Thick/Ginger/Oud) | Only partial tokens (`--fit-warm`, `--fit-oud`, green tint); no `.fit-theme-*` classes seen in inspected token block | Open; also blocked by serum identity question |
| Hero (§6) | 5-slide campaign slider, 16:9, mobile 4:5, pause/reduced-motion | Single static hero, one serum image | Open |
| Homepage order (§7) | Hero → value prop → concern → featured → questionnaire → routine recs → 3-step → daily care → science → ingredients → education → reviews → comparison → articles → FAQ → final CTA | Hero → quiz → follicle teaser → 3-step → 3 cards → FAQ | Missing ~9 sections; quiz before featured products |
| Header (§7) | Sản phẩm / Liệu trình / Khoa học / Kiến thức / Về FIT / Liên hệ + search/account/cart | Missing Khoa học, Liên hệ in desktop nav | Partial |
| Product range (§4, §7) | Themes assume Phyto Boost **and** Keep-Thick both exist | Catalogue 2027 confirms both serums (250 ml each, §2A); VN Woo still has one serum (SKU `FIT-KT-250`, slug `phyto-boost`); Keep-Thick has no VN SKU; Duo/Trio are VN bundles | **Owner decision / implementation gap** before Phase 3/4 theming |
| Naming | "Active Oud Wood" | Repo/homepage uses "Oudwood" | Inconsistent spelling |
| Claims (§2, §9) | No medical/regrowth/clinical implication without evidence + authorisation | VN copy is comparatively restrained; UK copy is not | Keep VN restraint; do not import UK claims wholesale |
| Packaging (§6) | Preserve bottle/pump/label | UK pages state twist cap, no pump mentioned | Verify actual packaging before image generation |
| Docs (§11) | Companion brand docs proposed | `docs/brand/` exists (new); `design/design-tokens.json` exists | Confirm contents align with DESIGN tokens |

## 7. Risks / unverified list

1. **Serum identity (updated by catalogue, §2A)**: Phyto Boost and Keep-Thick are two
   distinct 250 ml serums — no longer an identity unknown. Open item is store
   implementation: VN Woo has one serum SKU (`FIT-KT-250`, slug `phyto-boost`); owner
   must confirm which serum it physically is and whether Keep-Thick gets its own
   SKU/price/page. Affects claims, INCI, pricing, collection theme.
2. **UK page inconsistencies**: Active Conditioner Ginger INCI is identical to Active
   Shampoo Ginger INCI (likely UK copy error); Phyto Boost INCI contains apparent typos
   ("Prodanedoil", "Etyhylhexylglycerin") and lists caffeine, which its active list omits;
   Keep-Thick INCI lists caffeine/ginkgo not in its active list. Do not republish INCI
   without supplier confirmation.
3. **Clinical/lab claims** (PhytoSpherix™ +3%/45 d, +6%/90 d at 0.5%; Keep-Thick
   +27%/+10%; Seveov™ +93%/+169%/+36% **laboratory, 8 days**; DHT blocking,
   "clinically proven", "stimulates new growth", anti-inflammatory/healing for oud):
   now catalogue-stated for VN (§2A) but study protocols, VN advertising compliance
   and authorisation still unverified; Seveov™ figures must never run without their
   laboratory context.
4. **Badges** (no SLS/parabens/strong preservatives, recyclable packaging, made in
   England): now also stated in the VN catalogue 2027 (§2A); label/regulatory
   compliance for VN still to confirm. No reviews, ratings or certifications were found or
   are claimed in this audit.
5. **Visual identity of UK site** (colours, typography, photography style, packaging
   colours): not verified — text fetch only. DESIGN §4 palettes remain proposed, not
   packaging-derived.
6. **Live VN state**: possible empty product grid ("Chưa có sản phẩm phù hợp" in fetch),
   draft policy pages unlinked, placeholder stock, live-vs-main palette divergence,
   surgical-SSH deploy path with rollback risk.
7. **Asset rights**: UK renders/campaign images — licence for VN use unverified.
8. Prices above are UK GBP shelf prices at crawl time; the VN catalogue 2027 prints no
   prices. VN pricing is set in WooCommerce and was not audited here; prototype prices
   remain repo-sourced and labelled unverified.

## 8. Recommendations feeding Phase 3/4

1. Owner decision on serums first (catalogue confirms two distinct 250 ml serums, §2A;
   VN Woo has one SKU): stock both or one, fix SKU/slug/copy to match; then assign DESIGN §4
   collection themes only to products actually sold in VN (Ginger, Oud Wood, and the
   confirmed serum); park the unused theme.
2. Build homepage to DESIGN §7 order reusing existing quiz/routine/FAQ components; add
   value proposition, shop-by-concern, science (OXY-FIT-10 / complexes, with compliant
   paraphrase), ingredients, comparison (Ginger vs Oud Wood), articles, final CTA.
   Reviews section only with verified reviews — otherwise omit, do not fabricate.
3. Implement hero as accessible slider per §6 only after packaging photography is
   confirmed (twist cap vs pump) and asset rights cleared; generate separate mobile crops.
4. Add Khoa học + Liên hệ to desktop nav; standardise "Oud Wood" spelling site-wide.
5. Clean legacy token aliases (`--fit-sapphire`, `--fit-green` role clash) during Phase 3
   component work; update `PLAN.md` palette/font paragraph to match DESIGN.md.
6. Claims governance: create an approved-claims list (VN) sourced from the catalogue
   2027 + supplier dossiers, not UK web copy; every percentage/DHT claim stays blocked
   until evidenced and compliance-checked, Seveov™ lab figures only with context (§2A).
7. Pre-deploy: visual QA screenshots desktop/mobile, verify live product grid empty-state,
   link policy pages once approved, and follow DESIGN §10 checklist with surgical deploy
   + rollback reference.
