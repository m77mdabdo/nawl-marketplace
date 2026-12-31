# Nawl · نَوْل brand book

**صنعة البيوت العربية** · Handmade in Arab homes

Nawl is an Arab marketplace for what homes make: food and sweets, embroidery and pottery, perfume and incense, clothing and abayas. This book is the single reference for how Nawl looks and sounds on the website, the family dashboard, the app and in ads. The full brand strategy is in [docs/brand-strategy.md](../docs/brand-strategy.md).

This first version covers colour, typography, spacing, corners, shadows and the logo. Components (buttons, product card, family card…) are added in the screen design phase.

## Principles

1. **Craft first.** Photos and products are the hero; the interface stays calm and neutral around them.
2. **One accent colour per screen.** `fuwwa` for the primary action only. Everything else comes from `wool`, `sand` and `ink`.
3. **Borders before shadows.** Separate elements with `border` and `sand`; `shadow-md` only for menus and pop-overs.
4. **Arabic first, RTL by default.** Every layout is designed from the right, and English is its mirror. Logical CSS properties only (`margin-inline-start`…).
5. **Mobile first.** Families run their store from their phone: touch targets of at least 44 px, and one primary action at the bottom of the screen.

## Voice and writing

- Clear, neutral Arabic: light Modern Standard Arabic without pomposity, and no single country's dialect.
- Short sentences that start with the verb: «اطلبي الآن» (Order now), «أضف إلى السلة» (Add to cart).
- Always name the maker: "Made by Umm Fahd in Riyadh", never "a product from the seller".
- Craft words instead of warehouse words: craft, hand, weave; never SKU or "units".
- No exaggeration, no repeated exclamation marks, no emoji in the interface, no pity language.
- Error messages say what happened and what to do: "The payment didn't go through, and nothing was charged. Try another card."
- English only in the English interface; never mix the two languages in one sentence.

## Colour

Inspired by undyed wool and the natural dyes of traditional Arab weaving. Values for light and dark mode are in [tokens.json](tokens.json).

| Role | Token | When |
| --- | --- | --- |
| Page background | `wool` | Every screen |
| Cards and fields | `surface` | On top of `wool` |
| Quiet fill | `sand` | Section bands, selected rows, badges |
| Primary text | `ink` | All text and icons |
| Secondary text | `ink-muted` | Metadata and helper text |
| Primary action | `fuwwa` + `on-fuwwa` | One primary button per screen |
| Secondary brand | `olive` | Family badges and categories, never buttons |
| Links and information | `nila` | Links inside text |
| States | `success` `warning` `danger` | Always with an icon or a word |

Contrast rules (checked in both modes): `ink` and `ink-muted` exceed 4.5:1 on `wool`, `surface` and `sand`. `fuwwa` and `warning` as text only on `wool` and `surface` (on `sand` they fall below 4.5:1): use `fuwwa-strong` on `sand`. `border` is decorative only; field and outline-button borders use `border-strong` (3:1 or more).

## Typography

- **Display and page headings (h1, h2):** Noto Naskh Arabic Bold (Google Fonts). Naskh is the everyday handwritten style of Arabic, so the headings read as made by hand, which suits home crafts, while staying easy to read. IBM Plex Sans Arabic is drawn on Naskh proportions, so the two match. Changed from Reem Kufi in December 2026: the geometric Kufi looked like a template at heading sizes.
- **Smaller headings (h3 and below), buttons and labels:** IBM Plex Sans Arabic SemiBold.
- No letter-spacing on Arabic text: it breaks the joins between letters. English eyebrows may use it.
- **Sans:** IBM Plex Sans Arabic (Google Fonts) for the whole interface and body text, paired with IBM Plex Sans for English.
- **Logo wordmark:** Montserrat SemiBold, uppercase and letter-spaced (logo only).
- Arabic body text is never smaller than 16 px, with a line height of 1.7 or more.
- Numerals: Eastern Arabic numerals (١٢٣) in the Arabic interface by default, configurable per country.

## Spacing and corners

A 4 px grid. `space-4` is the card padding on mobile and `space-5` on larger screens. Corners are soft and small: `radius-md` for buttons and fields, `radius-lg` for cards, `radius-xl` for bottom sheets and the app icon.

## Logo

The approved logo: **the word «نول» in Arabic calligraphy inside a square**, with the Latin name **NAWL** underneath.

- **Mark:** the letters «نول» in flowing Arabic calligraphy, cut out of a dark brown square whose two top corners are rounded. Some strokes break out of the top of the square and switch colour as they leave it, topped by a leaf-shaped dot.
- **Wordmark:** NAWL in Montserrat SemiBold, uppercase and letter-spaced, centred under the mark.
- **Logo colours:** espresso brown `#302117` on beige `#F3E4C8`. Flat, with no gradients or shadows. These two colours belong to the logo; the interface's `ink` and `wool` are close to them and are used around it.

| File (in [logo-pack](logo-pack)) | Use |
| --- | --- |
| `nawl-logo-primary-transparent.svg` | Main logo (mark + NAWL) on a transparent background: letterhead, invoices, packaging |
| `nawl-logo-on-beige.svg` | The logo on its beige background |
| `nawl-logo-reversed-on-brown.svg` | On dark backgrounds |
| `nawl-mark-*.svg` | The mark alone: stamps, stickers, site header |
| `nawl-app-icon.svg` and `png/` sizes | App and browser icon (1024 px down to 16 px) |

Rules:

- Clear space around the logo is at least the width of the letter O in NAWL.
- Minimum size: the full logo 96 px wide; below that use the mark alone (minimum 24 px).
- Never stretch, rotate, add shadows or gradients, change the colours outside the approved versions, or place it on a busy photo without a beige background.
- The original artwork was drawn outside this system and converted to SVG curves; check the shapes before large-format printing.

Earlier drafts (the Sadu diamond, the three-thread noon, square Kufi) are kept in the design system for comparison only and are not used.

## Pattern

A thin geometric band of triangles and diamonds inspired by traditional Bedouin weaving (`nawl-sadu-band.svg`, kept in the design system). Used as a divider or edge: above the footer, on packaging tape, on ad borders. At most one band per page, and never behind text.

## Photography

Working hands, materials and close details in natural daylight. Real families and their workshops, not stock photos of models. Neutral backgrounds (linen, wood, stone). Product images in cards use a 4:5 ratio with `radius-lg` corners.

## Icons

Thin 1.5 px strokes, square ends, small soft corners, on a 24 px grid, in `ink` or `ink-muted`. Directional icons (arrow, back) mirror in RTL; object icons (cart, heart) do not.

## Motion and accessibility

- Short, calm transitions (150–200 ms); no bounce and no continuous motion.
- All motion stops under `prefers-reduced-motion: reduce`.
- A 2 px focus ring with a 2 px offset on every interactive element.
- Never convey meaning by colour alone: a state always has a word or an icon with its colour.
