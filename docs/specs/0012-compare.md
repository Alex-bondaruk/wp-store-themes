# Spec 0012: Product comparison

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-09
- Approved: 2026-12-09 by the project owner (recommendations in the open questions accepted)
- Related: `docs/pages.md` (compare listed as "later phase"), spec 0011 (wishlist, same plugin and the same storage
  approach), ADR 0004 (no external requests)

## Context
Computer equipment and other spec-heavy stores need side-by-side comparison. The page set lists compare as a later
phase and every theme spec excludes it. Products here are WooCommerce products with attributes and the SCF fields
used by the catalog. Unverified: which attributes the demo products carry; the comparison table is only as useful as
the attribute data (see open question 2).

## Goal
A visitor can add up to four products to a comparison from the catalog and the product page, and open a Compare page
that shows them side by side with price, image, availability and their attributes, on all six themes, without a
third-party plugin.

## Non-goals
Comparing across several categories at once, saved or shared comparisons, highlighting "better" values, a
recommendation engine, a comparison block for the block editor (the shortcode is enough), account storage (the list
lives in the browser).

## Scenarios
- A visitor ticks "Compare" on two product cards; a bar at the bottom shows 2 products and a link to the Compare page.
- On the Compare page the products appear in columns with attribute rows; rows where all values match can be hidden.
- A visitor tries to add a fifth product and sees a message that the limit is four.
- On a phone the table scrolls inside its own container; the page itself does not scroll sideways.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0012-AC1 | Given a product card or product page, when a visitor adds it to the comparison, then the control shows the pressed state and the compare bar shows the count | `tests/e2e/compare.spec.js` |
| S0012-AC2 | Given four products in the comparison, when a fifth is added, then it is refused with a visible message | `tests/e2e/compare.spec.js` |
| S0012-AC3 | Given the Compare page with products, when it opens, then each product is a column with image, title, price, availability and its attributes as rows | `tests/e2e/compare.spec.js` |
| S0012-AC4 | Given the Compare page, when "show only differences" is switched on, then rows with identical values are hidden | `tests/e2e/compare.spec.js` |
| S0012-AC5 | Given the Compare page with an empty list, when it opens, then an empty state links to the shop | `tests/e2e/compare.spec.js` |
| S0012-AC6 | Given any theme, when the shop, product and Compare pages are scanned with axe, then there are zero serious or critical violations, and the controls are at least 44 px | `tests/e2e/a11y.spec.js` |
| S0012-AC7 | Given any theme at 390 px, when the Compare page loads with four products, then the page has no horizontal scroll (the table scrolls inside its container) | `tests/e2e/layout.spec.js` |
| S0012-AC8 | Given the compare code, when a page is loaded, then there are no external requests and no render-blocking script in the head | `tests/e2e/performance.spec.js` |
| S0012-AC9 | Given the Ukrainian locale, when the Compare page is opened, then the strings are Ukrainian | `tests/e2e/pages.spec.js` |

## Design and behaviour
- The control is a checkbox-style button with a visible label "Compare" and `aria-pressed`; the compare bar is a
  region with a count and a link, announced politely when it changes.
- The table is a real `<table>` with a caption, row headers for attribute names and column headers with product
  names, wrapped in a focusable scroll container with an accessible name.
- States: empty, one product (message asking for a second), full (four), loading.
- Each theme styles the table with its own tokens; markup is shared and comes from the plugin.

## Data, hooks and interfaces
- Plugin `store-kit`, class `Compare`: shortcode `[storekit_compare]`; the control through the same WooCommerce hooks
  as the wishlist button; the Compare page renders from product IDs sent as a query list by the script.
- Storage: product IDs in `localStorage` (limit four), no server storage.
- Rows come from the product's visible attributes (`WC_Product::get_attributes`) plus price, stock and rating.
- Seed: `scripts/seed-pages.php` creates the Compare page (slug `compare`); the demo products get attributes so the
  table has content.
- Theme side: CSS only; Frame gets a pattern.

## Security and privacy
No personal data and no server storage. The page accepts product IDs from the script, validates them with `absint`,
limits them to four and shows only published products; output is escaped.

## Languages
English source strings; Ukrainian in `store-kit` `.po`/`.mo`. Attribute labels come from WooCommerce and Polylang.

## Performance
Script loaded only where a control or the page exists, deferred, target under 4 KB gzipped. The Compare page renders
its table server-side from the IDs, so no extra data requests. Lighthouse thresholds stay met.

## Risks and open questions
1. Same plugin, same script file as the wishlist? Recommendation: share one small storage module and keep two
   features; implement 0011 first.
2. The demo products have no meaningful attributes. Recommendation: extend the demo seed with a few attributes
   (memory, screen size, colour) in this spec's first slice; real data comes from the client.
3. Server-rendered table from a URL list makes a comparison shareable by accident. Recommendation: accept it; the
   list holds only product IDs and no personal data.
4. Frame's block product collection has no hook for the control. Recommendation: a render filter on the
   product-button block, recorded in the comparison document.

## Slices
1. Spec approved; shared storage module, `Compare` class, shortcode, page seed, demo attributes, AC1 to AC5 on Pure.
2. Styles for volt, folio, mart, norm; accessibility and layout tests (AC6, AC7).
3. Frame (pattern, render filter), Ukrainian strings, performance check (AC8, AC9), gallery refresh.

## Change log
- 2026-12-09: drafted.
- 2026-12-09: approved by the owner.
- 2026-12-09: implemented in three slices; the Ukrainian strings landed with slice 2. On Frame the controls come from `render_block` filters and the plugin's classic hooks are removed there, because the block product template fires them too (card got each control twice); recorded in `docs/comparison-classic-vs-block.md`.
