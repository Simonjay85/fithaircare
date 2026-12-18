# FIT Haircare Vietnam — Typography

> Status: **Proposed** (DESIGN.md §5). Verify Vietnamese glyph coverage and font licensing before production; self-host WOFF2, minimal weights, `font-display: swap`.

## Families

| Role | Family | Weights (proposed) | Subsets |
|---|---|---|---|
| Headings / display | **Manrope** | 500–800 (use 600/700/800) | vietnamese, latin |
| Body / UI | **Be Vietnam Pro** | 400, 500, 600, 700 | vietnamese, latin |
| Fallback | Inter, system sans-serif | — | — |

```css
--fit-font-display: "Manrope", "Inter", system-ui, sans-serif;
--fit-font-body: "Be Vietnam Pro", "Inter", system-ui, sans-serif;
```

## Fluid scale (clamp)

| Style | clamp() | ≈ mobile → desktop | Line-height | Weight / tracking |
|---|---|---|---|---|
| H1 | `clamp(2.3rem, 1.55rem + 2.5vw, 3.9rem)` | 37 → 62px (DESIGN range 48–64 desktop, 30–38 mobile) | 1.08–1.15 | 700–800, -0.02em |
| H2 | `clamp(2rem, 1.5rem + 1.7vw, 2.75rem)` | 32 → 44px | 1.15–1.25 | 700, -0.015em |
| H3 | `clamp(1.375rem, 1.15rem + 0.6vw, 1.75rem)` | 22 → 28px | 1.3 | 600–700 |
| H4 / card title | `clamp(1.125rem, 1.05rem + 0.3vw, 1.25rem)` | 18 → 20px | 1.35 | 600 |
| Body | `clamp(1rem, 0.97rem + 0.15vw, 1.125rem)` | 16 → 18px | 1.6–1.8 | 400 |
| Small / caption | `0.875rem` (14px) | — | 1.5 | 400–500, muted |
| Eyebrow / label | `0.75–0.8125rem` | — | 1.4 | 600–700, uppercase, +0.12em |
| Button | `0.9375–1rem` | — | 1.2 | 600 |

Tokens file carries H1–H3 clamps; H4/body/small above are proposed extensions consistent with DESIGN ranges. No fixed-height text containers; text must wrap and grow (Vietnamese strings run long).

## Vietnamese glyph notes

- Load the **vietnamese subset** for both families; Latin-only subsets break stacked diacritics (e.g. ệ, ữ, ộ, đ/Đ, ơ, ư, ă, â, ê, ô).
- Test string (must render without tofu/fallback shift): `Chăm sóc tóc từ gốc — da đầu khỏe mạnh, dưỡng chất chuyên sâu, ĐẶC BIỆT ƯỚC MƠ Ệ Ữ Ộ`.
- Diacritics need headroom: heading line-height ≥1.08 and no `overflow:hidden` cropping on H1/H2; check uppercase eyebrows with diacritics (e.g. `LIỆU TRÌNH`) — tone marks must not collide with the line above.
- Avoid faux-bold/italic synthesis; Vietnamese italic diacritics degrade quickly — prefer weight/color for emphasis.
- Numbers/prices: tabular figures if available (`font-variant-numeric: tabular-nums`) in prices/tables; format VND consistently site-wide (verify existing convention, don't invent a new one).

## Rules

- One H1 per page; logical heading order (SEO + a11y). Headings in carbon/primary/white per contrast table (`COLOR-SYSTEM.md`); body carbon, secondary muted.
- Reading width 760px; body ≥16px on mobile (prevents iOS input zoom on forms too — inputs ≥16px).
- Links: botanical `#276A5B` + underline on hover/focus (not color alone).
