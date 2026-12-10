# Spec 0016: Sticky add-to-cart bar

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-09
- Approved: 2026-12-10 by the project owner (recommendations in the open questions accepted)
- Related: spec 0014 (recently viewed: same opt-in pattern), spec 0010 (Frame block theme), ADR 0004 (no external
  requests)

## Context
On a product page the add-to-cart button scrolls out of view as soon as the visitor reads the description, the
specifications or the reviews. On a phone that means a long scroll back up to buy. Large stores solve this with a
bar that keeps the product name, the price and the button in reach. None of the six themes has it today. The feature
needs no server data: everything is already on the page. Unverified: how the bar behaves with variable products
whose options sit in the summary (see open question 2).

## Goal
When the visitor scrolls past the product's own add-to-cart button, a slim bar shows the product name, price and a
button that adds it to the cart (or, for variable products, scrolls back to the options), on all six themes, with no
third-party plugin and no external request.

## Non-goals
Quantity changes inside the bar, showing the bar on archive or cart pages, bundles or upsells in the bar, a cart
drawer, analytics of clicks.

## Scenarios
- A visitor scrolls down to the reviews of a simple product; a bar appears at the bottom with the name, price and an
  "Add to cart" button; one tap adds the product.
- The visitor scrolls back up until the real button is visible again; the bar disappears.
- On a variable product the bar button reads "Choose options" and scrolls back to the options form, moving focus to
  the first option.
- An out-of-stock product shows no bar.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0016-AC1 | Given a simple in-stock product, when the page loads at the top, then the bar is not visible; when the real button has scrolled out of view, then the bar is visible with the product name, price and button | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC2 | Given the bar is visible, when the real button is visible again, then the bar is hidden | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC3 | Given the bar, when its button is activated on a simple product, then the product is added once and the cart count changes | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC4 | Given a variable product, when the bar button is activated, then the page scrolls to the options and focus moves to the first option | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC5 | Given an out-of-stock product, when the page loads, then no bar is rendered | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC6 | Given any theme, when the bar is visible and scanned with axe, then there are zero serious or critical violations, the button is at least 44 px, and the bar does not cover the focused element (scroll padding) | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC7 | Given any theme at 390 px, when the bar is visible, then there is no horizontal scroll and the name truncates instead of wrapping the bar | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC8 | Given reduced motion, when the bar appears, then it does not animate; the script is deferred, loaded on product pages only, with no external request and no cookie | `tests/e2e/sticky-cart.spec.js` |
| S0016-AC9 | Given the Ukrainian locale, when the bar is shown, then its labels are Ukrainian | `tests/e2e/sticky-cart.spec.js` |

## Design and behaviour
- A fixed bar at the bottom of the viewport: product name (one line, truncated), price, button. Same colours and
  radius as the theme's primary button.
- Visibility comes from an `IntersectionObserver` on the real add-to-cart form; no scroll listener.
- The bar is a landmark-free `div` with `role="region"` and an accessible name; it is `hidden` when not needed, so it
  is out of the tab order.
- The page gets bottom padding while the bar is visible, and `scroll-padding-bottom` so a focused element is never
  hidden under it.
- Without JavaScript the bar is never shown (it is hidden in the markup).
- States: hidden (default), visible, adding (button `aria-busy`), added (the live region announces it through the
  WooCommerce notices already on the page).

## Data, hooks and interfaces
- Plugin `store-kit`, class `StickyCart`: renders the bar from the product object in
  `woocommerce_after_single_product` (name, price HTML, button text and URL); script `sticky-cart.js`.
- Simple products: the button submits the existing form (`form.cart`) so WooCommerce validation and notices stay in
  one place. Variable products: the button scrolls to the form.
- Theme side: classic themes opt in with `add_theme_support( 'storekit-sticky-cart' )`; CSS per theme. Frame places
  the bar with a render filter on the single-product template.

## Security and privacy
No data stored or sent beyond what a normal add-to-cart does. All output is escaped; the bar only repeats values
WooCommerce already prints.

## Languages
English source strings; Ukrainian in the `store-kit` `.po`/`.mo`.

## Performance
Script loaded on product pages only, deferred, target under 1.5 KB gzipped. No extra request. The bar is fixed, so it
adds no layout shift. Lighthouse thresholds stay met.

## Risks and open questions
1. Overlap with the cookie banner or chat widgets the client may add later. Recommendation: the bar uses a CSS custom
   property for its bottom offset so a client can raise it, and the spec does not build any banner.
2. Variable and grouped products. Recommendation: the bar button only scrolls to the options (no add from the bar),
   which avoids duplicating the variation logic.
3. Desktop. Recommendation: show the bar on all widths; the owner may prefer mobile only, which is one media query.

## Slices
1. Spec approved; `StickyCart` class, `sticky-cart.js`, theme opt-in, AC1 to AC5 on Pure.
2. Styles for volt, folio, mart, norm; accessibility and layout tests (AC6, AC7).
3. Frame (render filter), Ukrainian strings, motion and request checks (AC8, AC9), gallery refresh.

## Change log
- 2026-12-09: drafted.
- 2026-12-10: approved by the owner with the three recommendations. Slice 1 also adds a variable and a sold-out demo product to the seed (names outside "Demo product N") and resets demo stock on every seed run.
- 2026-12-10: implemented in three slices. A fast scroll from below the fold to past the button needed an observer root extended downwards (`rootMargin`), found by the 390 px test on Norm. On Frame the bar is a shortcode block at the end of the product template. The seed keeps the two extra demo products out of "Uncategorized" so the catalog filter tests keep their first category.
