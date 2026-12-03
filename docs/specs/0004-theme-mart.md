# Spec 0004: Theme "Mart" (dense marketplace), full page set

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/specs/0001-theme-pure.md`, `docs/adr/0004-fonts-and-icons.md`, `docs/adr/0005-woocommerce-pages-and-polylang.md`, `docs/pages.md`; static prototype `prototypes/templates/marketplace-dense/`

## Context
Fourth direction of the catalog. Information-dense, for large assortments (electronics, household, parts): a utility
strip, a wide search box, a category bar and a category list beside the catalog, many products per screen. The owner
approved continuing the catalog theme by theme; this one was picked next ("yes" to marketplace-dense first).

## Goal
A working WordPress theme "Mart" with every page of `docs/pages.md`, lorem ipsum content from the shared seed script,
content-only patterns and the same quality gates as the other themes, with a dense, scannable layout and no motion.

## Non-goals
Faceted filters (price, attributes, brand) and live search suggestions: both need a plugin and a `wp-plugin-vetting`
pass and are planned for a client project; a mega menu; animation; web fonts (ADR 0004); wishlist and compare;
multilingual WooCommerce pages (ADR 0005); the last direction (separate spec).

## Scenarios
- A prospect compares the four themes page by page on the same seeded content.
- A shopper picks a category from the list beside the catalog, sorts the products and adds several to the cart.
- A content manager edits the hero banners and the FAQ in content-only patterns.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0004-AC1 | Given the seeded demo site with Mart active, when each page of `docs/pages.md` is requested, then it returns 200 and renders its own template | `tests/e2e/pages.spec.js` |
| S0004-AC2 | Given the catalog, when a visitor adds a product to the cart, then the header cart count updates without reload; checkout can place an order with a test gateway | `tests/e2e/catalog-cart.spec.js`, `tests/e2e/checkout.spec.js` |
| S0004-AC3 | Given a page built from Mart patterns, when a content manager opens it in the editor, then sections are content-only | `manual: editor check per pattern, same checklist as S0001-AC4` |
| S0004-AC4 | Given any page at 1440, 700 and 390 px, when loaded, then there is no horizontal scroll and touch targets are at least 44 px | `tests/e2e/layout.spec.js` |
| S0004-AC5 | Given any page, when scanned with axe, then there are zero serious or critical violations | `tests/e2e/a11y.spec.js` |
| S0004-AC6 | Given the home, catalog and product pages, when measured by Lighthouse (mobile), then performance is at least 90 and there is no render-blocking JavaScript | `tests/e2e/performance.spec.js`, `lighthouserc.json` |
| S0004-AC7 | Given the theme, when `composer lint`, `composer phpstan` and `npm run lint` run, then all pass | `manual: CI runs the linters on every push` |
| S0004-AC8 | Given the catalog and a category page, when loaded on a wide screen, then the product categories are listed beside the products with the current one marked, and the grid shows at least four columns | `tests/e2e/catalog-layout.spec.js` |
| S0004-AC9 | Given any page, when its network requests are listed, then fonts total at most 60 KB in at most two WOFF2 files and icons come from one SVG sprite | `tests/e2e/assets.spec.js` |

## Design and behaviour
Direction "Mart": cool light-grey page background (`#f2f4f7`), white cards with thin borders, one strong blue accent
for links and buttons, a warm red-orange for sale prices and badges. Top utility strip (phone, delivery note, languages),
main header row with the logo, a wide search box, account and cart, then a category bar. Home: category list on the
left, a large promo banner and two small ones, then product rows ("Popular", "New") rendered with the WooCommerce
products shortcode. Catalog: category list on the left, a 4-5 column product grid, compact cards (image, two-line
title, price with the old price struck through, full-width add-to-cart). System fonts, no animation, SVG sprite for icons,
gradient placeholders until real images exist. States: empty cart, no search results, out of stock, 404.

## Data, hooks and interfaces
- A new theme folder `wp-content/themes/mart`, namespace `Mart\Theme`, text domain `mart`, CSS prefix `mart-`, created
  from Pure's structure and restyled; changes to templates (header, shop wrapper) are inside the theme.
- The category list uses the WooCommerce `product_cat` taxonomy (`wp_list_categories`); no new data.
- Shared: the demo seed gains twelve products in four categories with some sale prices (all themes benefit).
- Plugin `store-kit` and the seed scripts are otherwise shared. No new plugins.

## Security and privacy
Same as Pure: escape all output, nonces and capability checks on settings, no personal data stored.

## Languages
English source strings, Ukrainian `.po` carried over from Pure with `scripts/i18n-carry.py`, new strings translated.

## Performance
Targets in S0004-AC6; same rules as the other themes. A dense grid means many images: images keep width/height and
lazy loading.

## Risks and open questions
1. **Name.** Chosen by the assistant under the owner's standing permission: slug `mart`, namespace `Mart\Theme`, prefix
   `mart-`. The owner can veto and rename before launch.
2. **No facets.** Without a filter plugin the catalog is dense but not filterable; stated in non-goals.
3. **Touch targets in a dense layout.** Compact cards and the category bar must still give 44 px targets on mobile.
4. **Shortcode blocks in patterns** are not editable inline; the number of products is changed in the shortcode.

## Slices
1. Demo seed: twelve products, four categories, some sale prices (shared).
2. Scaffold from Pure, rename, tokens in `theme.json`.
3. Header: utility strip, wide search, category bar; footer and base styles.
4. Catalog: category list beside the grid, dense cards, sale price and badge.
5. Home patterns: category list, promo banners, product rows.
6. Single product, cart, checkout, account, company, blog, legal and 404 colours and forms.
7. Ukrainian translation; CI matrix includes `mart`.
8. All shared checks pass for Mart; spec set to Implemented.

## Change log
- 2026-12-03: first draft; approved by the owner's "yes" (marketplace-dense first).
- 2026-12-03: implemented; all shared checks pass for Mart (E2E, axe, layout with a wide font, editor validity).
