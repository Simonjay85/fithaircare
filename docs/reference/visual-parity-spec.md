# FIT Homepage — Visual Parity Spec (target: docs/reference/home-target.png)

The owner approved the target design in `home-target.png` (a 724px-wide scaled mock of a
desktop layout). `home-current-live.png` is the current live site (1920px screenshot).
Structure is the SAME in both; what differs is art direction quality. The goal is to make
the real homepage match the target closely, section by section, while keeping:
- WordPress block/Gutenberg architecture (patterns, template parts, dynamic blocks)
- WooCommerce data flow (prices/stock/links always from WC, never hard-coded)
- Existing block attributes and editor compatibility (no breaking attribute changes)
- Accessibility contracts (keyboard, aria, focus states, reduced motion)
- Deep green #002D23 / cyan #00BFC5 / ice #E2F4FF / gold #C9A45C tokens, square edges

## New assets (already in wp-content/themes/fit-haircare/assets/images/)
- `hero-campaign-product.webp` (1600x901) — campaign hero with the serum bottle already
  composited large, center-left, standing on the wet rocks. REPLACES hero-campaign.webp usage.
- `quiz-head-forehead.webp`, `quiz-head-crown.webp`, `quiz-head-all.webp` (720x720) — real
  top-down scalp photos for the quiz step-1 options.
- `follicle-science.webp` (1536x1024) — red/pink scientific follicle cross-section with dark
  teal surround. REPLACES follicle.webp on the home follicle section.
- `card-art-serum.webp`, `card-art-ginger.webp`, `card-art-oudwood.webp` (900x900) — light
  ice-blue glassy water art with the correct product bottle sharp in front.
- `serum-cutout.png` — transparent bottle cutout (spare, overlay use if needed).
- Ritual lifestyle photo: reuse existing `quiz-hairline.webp` (bright bathroom, man touching
  his hair/scalp) for the serum step of the ritual instead of the product splash image.

## Section 1 — Hero (patterns/fit-home-hero.php + assets/css/home.css)
Target composition vs current:
- Background image: `hero-campaign-product.webp` (bottle baked in). Remove the separate
  `<figure class="fit-home-hero__pack">` bottle overlay ENTIRELY — the bottle is now part of
  the background. The hero no longer needs the two-column layout for the packshot; copy column
  stays left (~45-50% width), right side stays empty so the man's face and the baked bottle
  remain visible.
- Hero is TALLER and more cinematic: min-height around 78-88vh on desktop (target ≈ 250px of
  724px-wide mock ⇒ roughly 2.9:1 width:height ratio at desktop scale; at 1440px wide that is
  ≈ 500-560px min-height). object-position must keep the man + bottle in frame right/center:
  approximately `62% center` on desktop; tune so the baked bottle at x≈47% of the image is not
  covered by the copy column. Copy column max-width ~520px.
- Eyebrow: cyan dash (36-40px wide, 3px tall) + "FIT HAIRCARE" letterspaced uppercase small,
  white/ice. (Current already close.)
- H1 much bigger and bolder: clamp to about 3.2-4rem desktop, weight 700, line-height ~1.06,
  max-width ~14ch. In target the headline dominates the left half.
- Lead paragraph: ice-white, max-width ~36ch.
- ONE gold CTA only: "Tìm liệu trình →" (with arrow), gold bg #C9A45C, dark ink text,
  padding generous (min-height ~54px), square edges. Remove any second/outline button on the
  homepage hero.
- Subtle dark gradient at the left so text stays readable; keep the right side cleaner so the
  man reads clearly.
- Mobile: hero may crop; object-position should favor the man/bottle (~70% center); bottle must
  remain visible — check 390px evidence. Copy sits over darkened bg.

## Section 2 — Quiz (inc/fit-interactions/blocks/hair-quiz/render.php + fit-interactions.css)
Target: a SINGLE compact band, much shorter vertically than current. Left aside ~33%:
title "Tìm liệu trình phù hợp" (~1.6-1.9rem), thin progress track with first segment cyan,
"Bước 1/3" label, then directly the dark-green "Tiếp tục →" button (the intro sentence and
hint can stay but small). Right main ~67%: question "Bạn thấy tóc thưa ở đâu?" (~1.3-1.5rem)
then THREE PHOTO OPTIONS in a row:
- Each option: the square top-down scalp photo (quiz-head-forehead/crown/all) displayed LARGE
  (fills the option width, aspect ~1:1), NO border box, NO checkbox-square top-right.
- Under each photo: a real radio circle (round, ~18-20px, green when checked) + label text
  beside it ("Hai bên trán" / "Đỉnh đầu" / "Toàn đầu"), centered under the photo.
- Hover: slight scale or shadow lift on photo; checked: cyan/green ring around the photo
  (outline or box-shadow ring, ~3px) — no ice background fill box.
- Remove/retire the inline SVG head illustrations entirely.
- Steps 2 and 3 (severity, scalp type) keep text options but restyle to match: no heavy boxes,
  clean rows with round radios, generous row height, hairline separators.
- Aside and main are separated by a hairline; overall vertical padding compact (~32-40px).
- Keep ALL behavior: validation, progressbar aria, back/next, result outcomes, reset, keyboard
  operability, focus-visible. Radios stay real inputs (visually they can be custom but must
  remain accessible). Do not rename data-fit-* hooks or break browser-test.py expectations —
  update tests/fixture only if markup contract genuinely changes, and keep every existing test
  passing.
- Mobile: photos row may shrink to 3 columns of small squares (target mobile behavior: keep
  3-up down to ~360px, photos small but visible); aside stacks above.

## Section 3 — Follicle education (patterns/fit-home-follicle.php + home.css)
- Swap image to `follicle-science.webp` (red scientific render).
- Right copy column: ice-blue background (#E2F4FF), cyan-dash eyebrow "FIT HAIRCARE",
  h2 "Hiểu về nang tóc", one short paragraph, then a TEXT LINK "Đọc bài viết →" in green with
  arrow — NOT a boxed outline button. Keep the small disclaimer line but small and muted.
- Layout stays flush full-bleed split 50/50. Image height in target is moderate (~340-420px
  desktop).

## Section 4 — Ritual (inc/fit-interactions/blocks/ritual/render.php + css)
- Tabs CENTERED as in target: title "Ba bước chăm sóc tóc" centered, tab row centered with
  hairline separators between "01 Gội" "02 Xả" "03 Dưỡng"; active tab has a thick dark-green
  underline (3-4px) — no cyan double-shadow.
- Panel: LEFT media = lifestyle photo. Serum step uses `quiz-hairline.webp` (bright bathroom
  lifestyle). Shampoo/conditioner keep their existing ritual images. Media is LARGE, filling
  left half, object-fit cover, slightly wider ratio than now (target ≈ 5:4 to 4:3).
- RIGHT copy column: ice-blue (#E2F4FF) solid or near-solid background (not white gradient);
  cyan eyebrow, product name large (~1.9-2.4rem), ONE short paragraph only — REMOVE the
  numbered guide list (`<ol class="fitx-ritual__guide">`) from all panels.
- "Xem hướng dẫn" link: round circle outline (~44px) with play triangle inside + text, as in
  target. Keep link target.
- Optional texture: a water/serum texture may bleed at the right edge of the copy column
  (use ritual-serum.webp heavily blurred at low opacity, right-positioned) — keep text fully
  readable; skip if it harms contrast.
- Keep APG tabs behavior and keyboard contract exactly.

## Section 5 — Products (fit-shop block + template-parts/product-card.php + shop.css)
Target cards (3 across):
- Media: the new glassy art images — serum card uses `card-art-serum.webp`, and the shampoo
  variant cards use `card-art-ginger.webp` / `card-art-oudwood.webp`. Media fills card width,
  square-ish (1:1), no border.
- HOMEPAGE selection must become: Serum Keep-Thick FIRST, then Active Shampoo Ginger, then
  Active Shampoo Oudwood (two scent variants of the shampoo — NOT the conditioner). Check how
  fit_shop_resolve_block_products picks products and how scent variants are represented; the
  two shampoo cards must deep-link to the shampoo product with the scent preselected, exactly
  like the classic front-page.php did with fit_group_product_url('shampoo','ginger').
- Card body below media, left-aligned: product name (bold, ~1.05rem), volume "250 ml" muted
  small, price bold dark (e.g. "1.500.000₫"), then FULL-WIDTH dark-green button
  "Thêm vào giỏ  +" for the serum; for the shampoo variants keep truthful behavior —
  if direct variation add-to-cart is implemented use "Thêm vào giỏ +", otherwise the same
  full-width dark-green button style but label "Chọn hương này" linking to the preselected
  variation URL. Visual style of buttons must be IDENTICAL dark-green full-width across all
  three cards.
- REMOVE the featured-card cyan border and the gold "BƯỚC SERUM" badge look from the homepage
  grid: all three cards visually equal, flat, no boxes/borders around cards (target has no
  card outlines, just images on white).
- Section header: "Sản phẩm FIT" left, "Xem tất cả sản phẩm →" text-link right, compact.
- IMPORTANT scope: prefer overriding media/art ONLY in the homepage block context or in the
  card template in a way that also improves shop archive cards without breaking them. Never
  hard-code prices. Verify existing shop tests (fit-shop/tests/test-shop-order.php) still pass.
- If the WooCommerce product image is needed elsewhere, do not change WC data — only the card
  presentation. Where a group has no mapped art asset, fall back to the WC image.

## Section 6 — FAQ (fit-interactions faq css only, light touch)
- Tighter rows: min-height ~52px, thinner dividers, title/intro column narrower.
- Keep everything functional; this is a minor polish.

## Section 7 — Footer (home.css only — do NOT edit parts/footer.html markup heavily)
- Compact paddings. Social links become small circular outline icon buttons aligned to bottom
  right area if feasible via CSS only; otherwise skip. LOW priority — do not risk breaking the
  production template-part overrides stored in the Site Editor DB.

## Verification requirements (all workers)
- PHP must lint: `php -l` every changed php file.
- Run the module's existing tests if present and keep them green
  (fit-interactions: `python3 inc/fit-interactions/tests/browser-test.py`;
   fit-shop: `php fit-shop/tests/test-shop-order.php` if applicable — check first).
- Produce fresh screenshot evidence at 1440px and 390px of the changed sections using the
  module fixture (fit-interactions fixture.php for B) or an updated fit365-home fixture.html
  (for A and C — update the fixture markup/styles to mirror the real implementation, including
  real images), saving PNGs into the module's screenshots/evidence folder.
- Compare your screenshots against docs/reference/home-target.png before finishing and iterate
  at least once on the biggest remaining visual gap.
- No horizontal overflow at any width 360/390/768/1440. No new console errors.
- Vietnamese copy unchanged unless the target clearly shows different copy.
