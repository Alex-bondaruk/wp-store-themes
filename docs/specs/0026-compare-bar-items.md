# Spec 0026: Compare bar shows the chosen products

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-17
- Approved: 2026-12-17 by the project owner (recommendations in the open questions accepted)
- Related: spec 0012 (comparison), spec 0011 (wishlist, whose REST route returns product cards), spec 0022 (empty
  cart suggestions reuse that route), ADR 0004 (no external requests)

## Context
Spec 0012 already gives every theme a fixed compare bar at the bottom of the shop. Today it shows only a count
("Products to compare: 2") and a link to the Compare page. A visitor cannot see which products are in the
comparison, and cannot take one out without opening the Compare page or finding the product card again. The bar is
the place where that decision happens, so this spec makes it show the chosen products. (The previous proposal
called this a new "pinned bar"; the bar exists, so the work is its content.) Unverified: how much room four items
leave on a 390 px screen next to the sticky add-to-cart bar (slice 2 measures it).

## Goal
The compare bar lists the chosen products (small image and name), each with a remove control, plus a "Clear" control,
on all six themes, with the list still kept only in the browser.

## Non-goals
Changing the Compare page or its table, reordering products, saved or shared comparisons, a second list, showing
prices or attributes in the bar, any server-side storage.

## Scenarios
- A visitor adds two products; the bar shows both with their images and names and the link "Compare products".
- The visitor removes one from the bar; it disappears, the count drops and the product card's control is no longer
  pressed.
- The visitor presses "Clear"; the bar hides and every compare control is unpressed.
- On a phone the items sit in one row that scrolls inside the bar; the page does not scroll sideways.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0026-AC1 | Given products in the comparison, when the bar is shown, then it lists each product with its image and name in the order they were added | `tests/e2e/compare-bar.spec.js` |
| S0026-AC2 | Given the bar lists products, when the remove control of one is used, then it leaves the bar, the count drops, the stored list changes and its card control is no longer pressed | `tests/e2e/compare-bar.spec.js` |
| S0026-AC3 | Given the bar lists products, when "Clear" is used, then the stored list is empty, the bar is hidden and all compare controls are unpressed | `tests/e2e/compare-bar.spec.js` |
| S0026-AC4 | Given a product is added or removed from a card, when the list changes, then the bar items update without a reload | `tests/e2e/compare-bar.spec.js` |
| S0026-AC5 | Given the item data request fails, when the bar renders, then the count and the link still work and no script error is raised | `tests/e2e/compare-bar.spec.js` |
| S0026-AC6 | Given the bar with four products on any theme, when scanned with axe, then there are no serious or critical violations, and every remove control and "Clear" are at least 44 px | `tests/e2e/compare-bar.spec.js` |
| S0026-AC7 | Given a viewport of 390 px with four products, when the bar is shown, then the page has no horizontal scroll and the bar does not cover the sticky add-to-cart bar | `tests/e2e/compare-bar.spec.js` |
| S0026-AC8 | Given the feature, when a page loads and the list changes, then every request is local and no cookie is set | `tests/e2e/compare-bar.spec.js` |
| S0026-AC9 | Given the Ukrainian locale, when the bar lists products, then the remove and clear labels are Ukrainian | `tests/e2e/compare-bar.spec.js` |

## Design and behaviour
- The bar keeps its region role and gains a list of items. Each item is a small image, the name and a remove button
  whose accessible name includes the product name. "Clear" sits next to the link.
- Item data (name, image, address) is fetched once for the ids in the list from the existing store-kit REST route
  used by the wishlist and the empty cart, then cached in memory; only ids not yet known are requested. Until the
  data arrives, or if it fails, the bar shows the count and the link exactly as today.
- The bar re-renders on the same list change that already updates the card controls, so there is no second source of
  truth. No new storage key.
- Reduced motion: items appear and disappear with no transition.

## Data, hooks and interfaces
- `assets/js/compare.js` gains the list rendering and the two controls; `Compare::render_bar` gains the empty list
  container, the "Clear" button and the translatable labels as data attributes. No new class, no new route.
- Each theme's stylesheet gets a small block "Compare bar items (spec 0026)" for the list and the controls.
- Seed: none; the demo products already have images or the placeholder.

## Security and privacy
No data stored or sent beyond the product ids the browser already keeps. The route returns published products only
(spec 0011). Names and images are inserted with `textContent` and a parsed image element, never as raw HTML from the
response.

## Languages
New strings: "Remove %s from the comparison", "Clear comparison"; Ukrainian in `store-kit-uk.po`.

## Performance
No new script file. One small request, only when the bar has items, only for ids not yet cached. The bar is fixed, so
it cannot shift the layout. Lighthouse is run on Frame and Pure before the slice is pushed.

## Risks and open questions
1. The existing route returns full card markup (title, image HTML). Recommendation: reuse it and read the title and
   the image `src` from it; add a lighter field only if the markup is awkward to parse (decide in slice 1).
2. Four items on a phone. Recommendation: one horizontally scrolling row inside the bar, names truncated, so the bar
   keeps a fixed height.
3. Where "Clear" goes when the bar is narrow. Recommendation: after the link, same row, wrapping below on 390 px.

## Slices
1. Spec approved; list rendering, remove and clear in the script and bar markup, styles on Pure; AC1 to AC5.
2. Styles for volt, folio, mart, norm and frame; accessibility and layout (AC6, AC7) on all six themes.
3. Ukrainian strings, request check (AC8, AC9), Lighthouse, gallery refresh if the shop screenshots change.

## Change log
- 2026-12-17: drafted.
- 2026-12-17: approved by the owner with the three recommendations.
- 2026-12-17: slice 2 found that the taller bar covered the sticky add-to-cart bar on product pages; `compare.js` now
  sets the existing `--storekit-sticky-offset` from the bar height so the sticky bar sits above it (AC7).
- 2026-12-17: implemented in three slices; AC1 to AC9 hold on all six themes. The bar is empty on the pages Lighthouse
  audits, so its budgets only guard against a regression of the script.
