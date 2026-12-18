# FIT Haircare Vietnam — Color System

> Status: **Proposed** (DESIGN.md §3). Tokens: `design/design-tokens.json`. Board: `design/color-palette.svg`. Contrast ratios computed per WCAG 2.x relative luminance; re-check every actual pairing in context (size/weight/background image).

## Master palette

| Token | Name | HEX | Role | CSS var |
|---|---|---|---|---|
| primary | Deep Emerald | `#082B25` | Header, identity, dark sections | `--fit-primary` |
| black | Carbon Black | `#101416` | Text, footer | `--fit-black` |
| green/botanical | Botanical Green | `#276A5B` | Accent, links | `--fit-green` / `--fit-botanical` |
| silver | Platinum Silver | `#BFC6CB` | Metallic/scientific details | `--fit-silver` |
| ivory | Soft Ivory | `#F5F5F2` | Main background | `--fit-ivory` |
| white | Pure White | `#FFFFFF` | Surfaces/cards | `--fit-white` |
| gold | Champagne Gold | `#D7C49E` | Primary CTA background | `--fit-gold` |
| gold-hover | Champagne Gold Hover | `#C5A06A` | CTA hover | `--fit-gold-hover` |
| muted | Muted Slate | `#626B70` | Secondary text | `--fit-text-muted` |
| border | Soft Border | `#DFE3E2` | Dividers, card borders | `--fit-border` |
| science | Science Ice | `#E2EBF0` | Educational sections | `--fit-science-bg` |

Note legacy aliases in tokens file: `--fit-green` historically = `#082B25`; DESIGN botanical may be `--fit-botanical`. Confirm mapping in theme before use; do not assume.

## Usage ratios (guide, not rigid)

55% white/ivory · 20% emerald · 15% carbon · 5% silver · 5% gold. Gold is a CTA/action color — if gold exceeds ~5% of a screen it stops reading as luxury. Emerald anchors identity (header + key dark sections); carbon carries text/footer; silver is detail only (rules, icons, metallic reflections), never body text on light.

## Contrast pairs (WCAG 2.2 AA: ≥4.5:1 normal text, ≥3:1 large text/UI)

| Foreground | Background | Ratio | Verdict |
|---|---|---|---|
| White `#FFFFFF` | Primary `#082B25` | 15.19:1 | ✅ all text |
| White | Carbon `#101416` | 18.52:1 | ✅ all text |
| Carbon | Gold `#D7C49E` | 10.83:1 | ✅ primary CTA |
| Carbon | Gold-hover `#C5A06A` | 7.60:1 | ✅ CTA hover |
| Carbon | Ivory `#F5F5F2` | 16.96:1 | ✅ body |
| Carbon | White | 18.52:1 | ✅ body |
| Muted `#626B70` | White | 5.45:1 | ✅ secondary text |
| Muted | Ivory | 4.99:1 | ✅ secondary text |
| Muted | Science `#E2EBF0` | 4.51:1 | ⚠️ passes AA normal, minimal margin — prefer carbon |
| Botanical `#276A5B` | White | 6.37:1 | ✅ links/accent text |
| Botanical | Ivory | 5.83:1 | ✅ links/accent text |
| White | Botanical | 6.37:1 | ✅ buttons/badges |
| Primary | Ivory | 13.91:1 | ✅ headings |
| Primary | Gold | 8.88:1 | ✅ text on gold (alt) |
| Gold | Primary | 8.88:1 | ✅ accent text on emerald |
| Silver `#BFC6CB` | Primary | 8.79:1 | ✅ detail/secondary on emerald |
| Silver | Carbon | 10.72:1 | ✅ detail/secondary on carbon |
| Carbon | Science | 15.33:1 | ✅ education sections |

Failing / avoid: silver or gold text on white/ivory; muted on emerald/carbon; white on highlight tints (see product system); border `#DFE3E2` is decorative only, never the sole indicator of state.

## Do / Don't

- Do: ivory page → white cards → emerald/carbon anchors → single gold CTA per viewport region.
- Do: keep header emerald on every collection page; scope collection color to hero/section accents.
- Don't: bright orange, pink, neon green; excessive gradients (subtle dark-to-darker photographic grading only); gold body text/borders everywhere; recoloring product packaging to match a theme.
- States: hover = gold-hover (CTA) / darker emerald or underline (links); focus = visible 2px outline offset, ≥3:1 against adjacent colors; disabled = muted on border tint + `aria-disabled`, not opacity alone.
