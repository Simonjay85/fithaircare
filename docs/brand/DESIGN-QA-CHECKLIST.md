# FIT Haircare Vietnam — Design QA Checklist

> Status: **Proposed** (DESIGN.md §9–10). No work is "complete" without visual evidence (before/after screenshots). Deploy only within owner release policy; record rollback reference.

## Before building
- [ ] Read `DESIGN.md`; tokens from `design/design-tokens.json` (no scattered hardcoded colors)
- [ ] Verify product range, packaging, names, ingredients, claims, prices, asset rights
- [ ] Capture before screenshots (desktop + mobile); back up affected files/data; rollback plan ready
- [ ] Build on staging / isolated preview first

## Responsive
- [ ] Verified at 360 / 390 / 768 / 1024 / 1440px: no horizontal overflow, no text/product overlap
- [ ] Hero: 16:9 desktop quiet zone respected; 4:5 mobile separately composed, pump/label uncropped
- [ ] Container 1320px, reading 760px, gutters 16–32px; long Vietnamese strings wrap (diacritics unclipped)
- [ ] Sticky header/purchase bar don't cover content; safe-area padding on mobile

## Accessibility / contrast
- [ ] Every text pairing WCAG 2.2 AA (≥4.5:1 normal, ≥3:1 large/UI) — see `COLOR-SYSTEM.md` table
- [ ] Keyboard: full nav/search/slider/questionnaire/FAQ operable; visible focus; logical tab order
- [ ] Touch targets ≥44px; forms labelled, inputs ≥16px, errors described in text
- [ ] Alt text descriptive (decorative `alt=""`); reduced-motion respected; slider pause control present

## Content integrity
- [ ] No invented reviews/ratings/certifications/medical or regrowth claims
- [ ] Questionnaire non-diagnostic framing present; comparison/ingredient claims verified
- [ ] Packaging in imagery exact (100% zoom check); no text baked into campaign assets

## SEO / performance targets (p75)
- [ ] Semantic HTML, single H1, logical headings, canonical, Product/Breadcrumb/Article schema where applicable
- [ ] Existing URLs/metadata preserved unless justified; no broken links; sitemap/indexing per policy
- [ ] WebP/AVIF + srcset + explicit dimensions; hero prioritized, below-fold lazy-loaded; WOFF2 minimal weights
- [ ] **LCP ≤2.5s · CLS ≤0.1 · INP ≤200ms** (field/lab evidence recorded, not assumed)

## Functional / release
- [ ] WooCommerce variations + cart tested; checkout reviewed **without** a real order
- [ ] Search, account, filters, forms (incl. email delivery) verified
- [ ] After screenshots captured; changes, blockers and evidence recorded
- [ ] Live verification post-release (HTTP 200 + index meta, not just page load); rollback reference logged
- [ ] Checkout logic / payments / customer data / accounts / permissions / DNS / infra: separate authorization obtained if touched
