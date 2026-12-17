# FIT Haircare — FIT-011 production release (17/12/2026)

**Deployment:** COMPLETE — https://fithaircare.vn/
**Scope:** FIT-011 SEO metadata and structured data, with no payment, order, user account, permissions, DNS or Temply Studio changes.

## Finding and root cause

- Rank Math 1.0.285 plugin was active, but `rank_math()->registration->invalid` was true and `rank_math()->frontend` was not initialized. WordPress therefore omitted Rank Math meta description and schema; archive canonical links were also missing.
- The legitimate plugin registration/licensing state was **not changed, spoofed, or bypassed**.
- Added a **theme-owned conditional fallback** that emits metadata only when Rank Math's frontend is absent, automatically deactivating its own emission when the plugin frontend becomes active. The fallback does not modify plugin authentication.
- Pre-existing live menu changes (Cửa hàng / Giới thiệu / Liên hệ) were reconciled and preserved.

## Changes

- WordPress post meta `rank_math_title` and `rank_math_description` updated for 5 product parents and 2 archive page records, using approved project copy from `docs/seo/vn-2026-12/products.md`; homepage description set in `rank-math-options-titles`.
- Theme added `inc/seo-fallback.php` and loaded it through `functions.php`. It renders one meta description for supported pages and missing canonical links for shop/blog archives; singular canonical remains WordPress core.
- Structured data is dynamically generated from actual WooCommerce SKU, current price, currency and in-stock flag. Product images are sourced from existing WooCommerce attachments. No fabricated ratings, ingredients, policy terms or medical benefit claims.
- Schema types: WebSite (homepage), CollectionPage (shop), Blog (journal), Product (5 PDPs), BlogPosting (the audited article).

## Acceptance results (production)

| Check | Result |
| --- | --- |
| HTTP 200, one nonempty title and one H1 | 9/9 |
| Exactly one nonempty meta description | 9/9 |
| Exactly one self-referencing HTTPS canonical | 9/9 |
| Valid JSON-LD JSON with expected type | 9/9 |
| `tools/qa-seo.py` offline HTML snapshot validation | PASS 9/9 |
| Chrome desktop 1440 × 900 & mobile 390 × 844 | PASS 8/8 across Home, Shop, Shampoo, Journal |
| Browser JS errors | 0 on validated views |
| Horizontal overflow | 0 on validated views |
| Product schema offers | 5/5 products, current WooCommerce SKU/price/availability |

Evidence:
- `docs/audit-2026-12-17/seo-postdeploy.json`
- `docs/audit-2026-12-17/seo-manifest.json`
- `docs/audit-2026-12-17/evidence/fit011-browser-checks.json`
- Screenshot pairs in `docs/audit-2026-12-17/evidence/` (before and after).
- Raw HTML snapshots under `docs/audit-2026-12-17/seo-html/` are local QA artifacts containing public-page markup and possible ephemeral nonces; **do not publish those raw files**.

## Backup & rollback

Protected root-owned directory: `/var/backups/fitvn/fit011-20261217T140314Z`.

- `before.sql`: full database backup prior to metadata writes; SHA-256 recorded by release operator.
- `functions.php.before`: original live theme loader with existing navigation intact.
- New deployed `inc/seo-fallback.php` may be removed only after restoring the previous `functions.php` (otherwise PHP fatal will occur).
- If rollback is needed, use the release operator: restore `functions.php.before` to the FIT theme and remove the fallback include file; restore affected Rank Math post-meta and homepage settings from the protected SQL backup **without blindly importing the entire database over newer orders**. Do not alter permissions or other sites.

## Explicit exclusions and follow-ups

- Official Rank Math registration/connection remains invalid. Theme fallback is a temporary, guarded output layer; complete proper plugin registration later and re-test for duplicate metadata.
- Google Rich Results Test, Search Console indexing, CWV/Lighthouse and real purchase flow were **not** covered by these tests. Passing syntax does not guarantee Google rich results eligibility.
- FIT-001 ingredient INCI, FIT-003 store policies and FIT-005 authentic reviews remain blocked on verified/approved source material. No content was invented or published for these.
- FIT-006–FIT-010 are separate backlog tasks, not claimed complete here.
- No live customer orders, payment settings, database users, DNS, nginx or Temply Studio files were changed.
