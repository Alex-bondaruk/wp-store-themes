# Spec 0019: Free shipping progress

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-11
- Approved: 2026-12-11 by the project owner (recommendations in the open questions accepted)
- Related: spec 0017 (stock notice: same opt-in and Frame workaround pattern), spec 0016

## Context
Many shops offer free delivery above an order amount. Shoppers rarely know how close they are, so the cart and the
mini cart are a natural place to say "Add 350 more for free delivery". WooCommerce already stores the threshold: the
"Free shipping" method of a shipping zone has a "minimum order amount" (`min_amount`) and the cart knows its
subtotal. Unverified: whether the client uses WooCommerce's free shipping method at all or a fixed amount of their
own (see open question 1). The themes today show no such hint.

## Goal
The cart page and the mini cart show how much is left to reach free delivery, or that it is reached, with a
progress bar, on all six themes, without new settings; the five classic themes need no JavaScript, Frame uses a
small script (see Design).

## Non-goals
Calculating shipping costs, weight or class rules, coupon-based free shipping, per-country messages beyond the zone
WooCommerce already picks, a checkout banner, changing shipping methods.

## Scenarios
- A visitor with 650 in the cart and a 1000 threshold sees "Add 350 more for free delivery" and a 65% bar.
- A visitor whose cart reaches the threshold sees "Free delivery is included" and a full bar.
- A visitor with an empty cart sees nothing.
- A shop with no free-shipping threshold configured shows nothing at all.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0019-AC1 | Given a cart below the threshold, when the cart page is shown, then the notice states the remaining amount in the shop currency and the bar shows the matching share | `tests/e2e/shipping-progress.spec.js` |
| S0019-AC2 | Given a cart at or above the threshold, when the cart page is shown, then the notice says free delivery is included and the bar is full | `tests/e2e/shipping-progress.spec.js` |
| S0019-AC3 | Given an empty cart, or a shop without a threshold, when the cart or mini cart is shown, then no notice is printed | `tests/e2e/shipping-progress.spec.js` |
| S0019-AC4 | Given any cart, when the share is computed, then it is an integer from 0 to 100 and the remaining amount is never negative | `tests/Unit/ShippingProgressTest.php` |
| S0019-AC5 | Given a cart update (quantity change or removal), when WooCommerce refreshes the cart, then the notice matches the new subtotal | `tests/e2e/shipping-progress.spec.js` |
| S0019-AC6 | Given a theme that opens a mini cart drawer, when it is open, then it shows the same notice | `manual: no theme has a drawer; the classic themes show only a count and the Frame mini cart links to the cart page` |
| S0019-AC7 | Given any theme, when the notice is scanned with axe, then there are zero serious or critical violations; the bar exposes `role="progressbar"` with value, min and max; the text has 4.5:1 contrast | `tests/e2e/shipping-progress.spec.js` |
| S0019-AC8 | Given any theme at 390 px, when the notice is shown, then there is no horizontal scroll and nothing overlaps the cart totals | `tests/e2e/shipping-progress.spec.js` |
| S0019-AC9 | Given the feature, when the cart page loads, then no external request is made and no cookie of its own is set | `tests/e2e/shipping-progress.spec.js` |
| S0019-AC10 | Given the Ukrainian locale, when the notice is shown, then its wording is Ukrainian | `tests/e2e/shipping-progress.spec.js` |

## Design and behaviour
- The notice sits above the cart table and at the top of the mini cart: one line of text and a thin bar. The bar uses
  each theme's accent colour; the bar track and text pass 4.5:1 contrast (the Volt dark theme gets lighter colours).
- The bar is a `div` with `role="progressbar"`, `aria-valuenow`, `aria-valuemin`, `aria-valuemax` and an accessible
  name from the text. The width comes from a CSS custom property set inline, so no script is needed.
- Amounts use `wc_price()`; the cart is the source of truth, so cart refreshes (which replace the cart markup)
  re-render the notice.
- States: below threshold, reached, hidden (empty cart or no threshold).

## Data, hooks and interfaces
- Plugin `store-kit`, class `ShippingProgress`: pure `share( $subtotal, $threshold )` and `remaining(...)`, plus the
  threshold lookup; hooked to `woocommerce_before_cart` and the mini cart hook when the theme has
  `add_theme_support( 'storekit-shipping-progress' )`. Shortcode `[storekit_shipping_progress]`.
- Frame (block theme): the cart is a block that updates in the browser. A shortcode block in the cart template prints
  the first state; `assets/js/shipping-progress.js` (loaded only for block themes) then repaints it from the
  `wc/store/cart` data store whenever the cart changes. It makes no request of its own.

## Security and privacy
No data stored or sent. Output escaped; amounts are numbers formatted by WooCommerce.

## Languages
English source strings ("Add %s more for free delivery", "Free delivery is included"); Ukrainian in the `store-kit`
`.po`/`.mo`.

## Performance
Server-rendered from the cart object WooCommerce already loaded; the threshold lookup is one zone-method read per
request, cached in the request. No new assets beyond a few CSS lines per theme.

## Risks and open questions
1. Source of the threshold. Recommendation: read the minimum amount of the free shipping method in the customer's
   shipping zone, and show nothing when none exists; a shop that wants a hint but does not use that method configures
   the method rather than a separate setting.
2. Subtotal basis. Recommendation: use the cart subtotal after discounts and excluding tax unless the free shipping
   method is set to ignore discounts, mirroring WooCommerce's own check.
3. Frame's cart and mini cart blocks. Recommendation: try the shortcode block and a render filter in slice 3; record
   the result in `docs/comparison-classic-vs-block.md`.

## Slices
1. Spec approved; `ShippingProgress` class with unit tests (AC4), free shipping configured in the seed, AC1 to AC3
   and AC5 on Pure.
2. Mini cart, layout and contrast on Volt, Folio, Mart, Norm (AC6 to AC8).
3. Frame, Ukrainian strings, request check (AC9, AC10), gallery refresh.

## Change log
- 2026-12-11: drafted.
- 2026-12-11: approved by the owner with the three recommendations.
- 2026-12-13: Frame decision (owner approved option 1): the block cart updates client-side, so Frame gets a small script that reads the `wc/store/cart` store; the classic themes stay script-free. AC6 became manual: no theme opens a mini cart drawer (Frame's mini cart navigates to the cart page).
- 2026-12-13: implemented in three slices; CI infrastructure flakes (WordPress install, playwright install) hit several runs without a code cause.
