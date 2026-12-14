# Spec 0021: Add-to-cart confirmation

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-14
- Approved: 2026-12-14 by the project owner (recommendations in the open questions accepted)
- Related: spec 0016 (sticky bar adds by clicking the real button), spec 0020 (quantity stepper), spec 0019 (shipping
  progress)

## Context
On the catalog, "Add to cart" runs through WooCommerce's ajax: the button gets an "added" state and a small "View cart"
link, and the header count changes. A sighted visitor sees the count tick; a screen reader user hears nothing, and a
sighted visitor on a phone may not see the header at all because the count sits far above the tapped card. On the
product page the form reloads the page and prints WooCommerce's notice. Unverified: whether each theme's cart count
updates on the ajax add (the work of slice 1 checks it), and what the Frame block cards do (they use the Store API, not
the classic ajax event).

## Goal
Every successful add to cart from a catalog card or the sticky bar is confirmed with a short message near the bottom
of the screen, "Added to cart: <name>" with a "View cart" link, announced politely to assistive technology, on all six
themes, without a third-party plugin and without new settings.

## Non-goals
A mini cart drawer, undo, a product image in the message, confirmation on the cart page, replacing WooCommerce's notice
on the product page (it stays; this spec covers the ajax adds).

## Scenarios
- A visitor taps "Add to cart" on a catalog card; a message "Added to cart: Demo product 1 – View cart" appears for
  a few seconds and a screen reader announces it.
- The visitor adds a second product; the message updates instead of stacking.
- The visitor presses Escape or waits; the message disappears and focus is untouched.
- With JavaScript off, nothing changes: the page reloads with WooCommerce's own notice.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0021-AC1 | Given a catalog card, when "Add to cart" succeeds, then a message names the product and offers a "View cart" link to the cart page | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC2 | Given a message is shown, when a second product is added, then there is still one message and it names the second product | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC3 | Given a message is shown, when five seconds pass or Escape is pressed, then it disappears; keyboard focus does not move | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC4 | Given an add that fails (out of stock, error), when the response returns, then no confirmation appears | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC5 | Given the sticky bar adds a product (spec 0016), when it succeeds, then the reloaded page shows WooCommerce's own notice naming the product, and no second confirmation appears | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC6 | Given the message, when assistive technology is used, then it sits in a polite live region that exists before the add and is announced once | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC7 | Given any theme, when the message is shown, then axe reports no serious or critical violations, the text has 4.5:1 contrast, the link target is at least 44 px and the message does not cover the sticky bar or cause horizontal scroll at 390 px | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC8 | Given reduced motion is requested, when the message appears, then it does not animate | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC9 | Given the feature, when a page loads, then the script is local and deferred and no external request or cookie is added | `tests/e2e/add-confirmation.spec.js` |
| S0021-AC10 | Given the Ukrainian locale, when the message is shown, then its wording is Ukrainian | `tests/e2e/add-confirmation.spec.js` |

## Design and behaviour
- One `div` in the page footer, `role="status"` (a polite live region), empty and hidden until needed. Its text is
  written after the add so the announcement is reliable. It sits above the sticky bar when that is visible.
- The product name comes from the clicked card's own data (`data-product_id` plus the title in the card), never from
  the ajax response HTML.
- Classic themes listen to WooCommerce's `added_to_cart` event; Frame listens to the Store API cart change (the
  `wc/store/cart` store). Failed adds fire no event, so nothing shows.
- Styling uses each theme's tokens; Volt uses its light-on-dark colours.

## Data, hooks and interfaces
- Plugin `store-kit`, class `AddConfirmation`, opt-in `add_theme_support( 'storekit-add-confirmation' )`; script
  `assets/js/add-confirmation.js` loaded on shop, category, search, home and product pages (not the cart or checkout),
  with its strings and the cart URL passed as inline JSON.

## Security and privacy
No data stored or sent. The product name is written with `textContent`, never HTML.

## Languages
English source strings ("Added to cart: %s", "View cart"); Ukrainian in the `store-kit` `.po`/`.mo`.

## Performance
About 1 KB of script, deferred. Frame's version needs `wp-data`, so it loads only where the Store API cart is used and
is checked with Lighthouse before the slice is pushed (lesson of spec 0019).

## Risks and open questions
1. Event source on Frame. Recommendation: confirm in slice 1 on Pure, decide the Frame approach in slice 3 by watching
   the `wc/store/cart` item count rise after the Store API answer.
2. Duplicate announcements with WooCommerce's own screen-reader text. Recommendation: test with the live region only
   and remove nothing from WooCommerce; the region is polite and short.
3. Product page form. Recommendation: leave it alone (full reload and WooCommerce's notice).

## Slices
1. Spec approved; `AddConfirmation` class and script, Pure styling, AC1 to AC4 on Pure.
2. Sticky bar, colours and layout on Volt, Folio, Mart, Norm (AC5 to AC8).
3. Frame, Ukrainian strings, request check (AC9, AC10), gallery refresh.

## Change log
- 2026-12-14: drafted.
- 2026-12-14: approved by the owner with the three recommendations.
- 2026-12-14: AC5 corrected during slice 2. The sticky bar submits the product form, which reloads the page and prints WooCommerce's own notice (already announced as an alert), so the ajax confirmation has nothing to add there; the criterion now checks that exactly one message appears. This also resolves the conflict with open question 3.
- 2026-12-14: implemented in three slices. Open question 1 answered: the Frame product button block fires a `wc-blocks_added_to_cart` DOM event on `document.body` after a successful Store API add, with no product in it, so the script remembers the last pressed card button and takes the name from its card. This needs no `wp-data`, so Frame pages load no extra dependency. A failed Store API answer fires no event, so nothing shows.
