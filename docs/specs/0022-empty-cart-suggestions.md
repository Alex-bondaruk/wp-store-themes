# Spec 0022: Empty cart suggestions

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-14
- Approved: 2026-12-14 by the project owner (recommendations in the open questions accepted)
- Related: spec 0014 (recently viewed: same storage module and card route), spec 0011 (wishlist), spec 0019 (shipping
  progress: the cart page already carries store-kit blocks)

## Context
A visitor who opens the cart with nothing in it sees WooCommerce's "Your cart is currently empty" message and a
"Return to shop" button, and nothing else. This is a dead end: the visitor who just removed an item, or who lost the
session, has to start the path again. The recently viewed module (spec 0014) already keeps the last products a
visitor opened in browser storage and has a public route that returns card data for a list of product IDs. Unverified:
how the Frame block cart renders its empty state (a block, not the classic `cart-empty` template), and whether the
classic hook `woocommerce_cart_is_empty` fires on all five classic themes (the work of slice 1 checks it).

## Goal
When the cart is empty, the cart page shows up to four products the visitor looked at recently (or, if there is no
history, nothing extra), as cards with a link back to each product, on all six themes, without a third-party plugin and
without server storage.

## Non-goals
Personalised or algorithmic recommendations, bestsellers or "popular" lists, a restore-previous-cart feature, any
change to the non-empty cart, the mini cart, or the checkout.

## Scenarios
- A visitor removes the last item from the cart; under the empty message appears "Recently viewed" with up to four
  cards, newest first.
- A new visitor opens the empty cart; they see only WooCommerce's message and the shop button (no empty box).
- A product that was unpublished since the visit silently drops out of the row.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0022-AC1 | Given a visitor who opened products A and B and has an empty cart, when the cart page loads, then A and B appear as cards, newest first | `tests/e2e/empty-cart.spec.js` |
| S0022-AC2 | Given six opened products, when the empty cart loads, then at most four cards appear | `tests/e2e/empty-cart.spec.js` |
| S0022-AC3 | Given a visitor with no history, when the empty cart loads, then no suggestions section is rendered or visible | `tests/e2e/empty-cart.spec.js` |
| S0022-AC4 | Given a cart with an item, when the cart page loads, then no suggestions section appears | `tests/e2e/empty-cart.spec.js` |
| S0022-AC5 | Given the last item is removed on the cart page, when the cart refreshes to the empty state, then the suggestions appear without a full reload | `tests/e2e/empty-cart.spec.js` |
| S0022-AC6 | Given a product that is no longer published, when the row loads, then it is dropped without an error | `tests/e2e/empty-cart.spec.js` |
| S0022-AC7 | Given any theme, when the section is shown, then axe reports no serious or critical violations, card links are at least 44 px and there is no horizontal scroll at 390 px | `tests/e2e/empty-cart.spec.js` |
| S0022-AC8 | Given the feature, when the empty cart loads, then no cookie is set and there is no external request | `tests/e2e/empty-cart.spec.js` |
| S0022-AC9 | Given the Ukrainian locale, when the section is shown, then its heading is Ukrainian | `tests/e2e/empty-cart.spec.js` |

## Design and behaviour
- A section titled "Recently viewed", the same card markup the recently viewed row and the wishlist page use, placed
  after WooCommerce's empty message and before nothing else. It is `hidden` until it has cards, so there is no layout
  jump.
- Classic themes: the section is printed from `woocommerce_cart_is_empty`. Frame: a shortcode block in
  `page-cart.html`, shown only when the cart is empty (see open question 1).
- The row is a real list of links; no carousel script.
- After a cart update the section is rebuilt when the empty state appears (WooCommerce replaces the cart markup on
  ajax update, as seen in spec 0019).

## Data, hooks and interfaces
- Plugin `store-kit`, class `EmptyCart`, opt-in `add_theme_support( 'storekit-empty-cart' )`. It reuses the recently
  viewed storage module and the product-data route; it adds no route, option or table.
- Script `assets/js/empty-cart.js`, loaded on the cart page only.

## Security and privacy
Same as spec 0014: the history stays in the visitor's browser, nothing is sent except the product IDs to the site's
own route. Card text is written with `textContent`; the route already escapes its output.

## Languages
Reuses "Recently viewed". No new source strings are expected; Ukrainian is already in the `store-kit` `.po`.

## Performance
Script of about 1 KB on the cart page only, one request to the existing route when there is history, none otherwise.
Frame is checked with Lighthouse before the slice is pushed (lesson of spec 0019).

## Risks and open questions
1. Frame empty state. Recommendation: render the shortcode block only on the cart page and let the script show it when
   the block cart reports zero items; decide in slice 3 after reading the real markup.
2. Showing history on the cart page may feel intrusive to some visitors. Recommendation: accept, since the data never
   leaves the browser and the row is plain product links.
3. Suggesting something when there is no history (for example the newest products). Recommendation: do not; an empty
   cart without history stays exactly as WooCommerce prints it.

## Slices
1. Spec approved; `EmptyCart` class and script, Pure styling, AC1 to AC4 and AC6 on Pure.
2. Ajax refresh to the empty state, colours and layout on Volt, Folio, Mart, Norm (AC5, AC7).
3. Frame, Ukrainian check, request check (AC8, AC9), gallery refresh.

## Change log
- 2026-12-14: drafted.
- 2026-12-14: approved by the owner with the three recommendations.
- 2026-12-14: implemented in three slices. Open question 1 answered: the Frame cart template carries a
  `[storekit_empty_cart]` shortcode block after the cart content; the section is always in the page and the script
  follows the `wc/store/cart` store (loaded with the `wp-data` dependency on the cart page only), showing the
  suggestions when the store reports no items and hiding them again when an item is added. Classic themes print the
  section from `woocommerce_cart_is_empty` and rescan after WooCommerce's `updated_wc_div` event.
