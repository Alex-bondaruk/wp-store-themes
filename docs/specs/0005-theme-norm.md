# Spec 0005: Theme "Norm" (utility classic), full page set

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/specs/0001-theme-pure.md`, `docs/specs/0004-theme-mart.md`, `docs/adr/0004-fonts-and-icons.md`, `docs/pages.md`; static prototype `prototypes/templates/utility-classic/`

## Context
Fifth and last direction of the catalog. Task-first and familiar: a light utility strip, a pill search, a row of
category pills, a photo mosaic on the home page and a catalog with a filter-style column. No animation. The owner
approved this direction ("yes" to continue with utility-classic after Mart).

## Goal
A working WordPress theme "Norm" with every page of `docs/pages.md`, lorem ipsum content from the shared seed script,
content-only patterns and the same quality gates as the other themes.

## Non-goals
Real faceted filters (price, attributes) and live suggestions: they need a plugin and a `wp-plugin-vetting` pass, planned
per client; animation; web fonts (ADR 0004); wishlist and compare; multilingual WooCommerce pages (ADR 0005).

## Scenarios
- A prospect compares the five themes page by page on the same seeded content.
- A shopper picks a category pill, sorts the list and adds products to the cart.
- A content manager edits the home mosaic and the FAQ in content-only patterns.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0005-AC1 | Given the seeded demo site with Norm active, when each page of `docs/pages.md` is requested, then it returns 200 and renders its own template | `tests/e2e/pages.spec.js` |
| S0005-AC2 | Given the catalog, when a visitor adds a product to the cart, then the header cart count updates without reload; checkout can place an order with a test gateway | `tests/e2e/catalog-cart.spec.js`, `tests/e2e/checkout.spec.js` |
| S0005-AC3 | Given a page built from Norm patterns, when a content manager opens it in the editor, then sections are content-only | `manual: editor check per pattern, same checklist as S0001-AC4` |
| S0005-AC4 | Given any page at 1440, 700 and 390 px, when loaded, then there is no horizontal scroll and touch targets are at least 44 px | `tests/e2e/layout.spec.js` |
| S0005-AC5 | Given any page, when scanned with axe, then there are zero serious or critical violations | `tests/e2e/a11y.spec.js` |
| S0005-AC6 | Given the home, catalog and product pages, when measured by Lighthouse (mobile), then performance is at least 90 and there is no render-blocking JavaScript | `tests/e2e/performance.spec.js`, `lighthouserc.json` |
| S0005-AC7 | Given the theme, when `composer lint`, `composer phpstan` and `npm run lint` run, then all pass | `manual: CI runs the linters on every push` |
| S0005-AC8 | Given the catalog on a wide screen, when loaded, then product categories appear as pills above the grid with the current one marked | `tests/e2e/catalog-layout.spec.js` |
| S0005-AC9 | Given any page, when its network requests are listed, then fonts total at most 60 KB in at most two WOFF2 files and icons come from one SVG sprite | `tests/e2e/assets.spec.js` |

## Design and behaviour
Direction "Norm": white page, light grey panels, near-black text, a strong blue brand colour with a yellow accent
on the logo and primary highlights, a burnt orange for sale prices. Light grey utility strip, header with a blue logo
badge, a pill search and the menu, then a row of category pills. Home: a photo-style mosaic (one large and four small
tiles with a title each), then product rows. Catalog: category pills above a 4-column grid of plain cards (image, name,
price, stock note, button). System fonts, no animation, SVG sprite icons, gradient placeholders.

## Data, hooks and interfaces
- New theme folder `wp-content/themes/norm`, namespace `Norm\Theme`, text domain `norm`, prefix `norm-`, created from
  Pure's structure and restyled; no changes outside the theme except shared config and tests.
- Category pills use the `product_cat` taxonomy; no new data.

## Security and privacy
Same as Pure: escape all output, no personal data stored.

## Languages
English source strings, Ukrainian `.po` carried from Pure with `scripts/i18n-carry.py`, new strings translated.

## Performance
Targets in S0005-AC6; same rules as the other themes.

## Risks and open questions
1. **Name.** Chosen by the assistant: slug `norm`, namespace `Norm\Theme`, prefix `norm-`. The owner can veto it.
2. **No real filters.** Pills navigate by category only; stated in non-goals.
3. **Similarity to Mart.** Both are light and catalog-heavy; Norm differs by the pill row, the mosaic and its colours.

## Slices
1. Scaffold from Pure, rename, tokens.
2. Header: utility strip, pill search, category pill row.
3. Catalog: pills above the grid, plain cards with stock note.
4. Home: mosaic and product rows.
5. Remaining pages colours and forms; Ukrainian translation; CI matrix.
6. All shared checks pass; spec set to Implemented.

## Change log
- 2026-12-03: first draft; approved by the owner's "yes".
- 2026-12-03: implemented; all shared checks pass for Norm (E2E, axe, layout with a wide font, editor validity).
