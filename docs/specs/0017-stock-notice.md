# Spec 0017: Stock notice

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-10
- Approved: 2026-12-11 by the project owner (recommendations in the open questions accepted)
- Related: spec 0016 (sticky bar: same opt-in pattern and Frame workarounds), spec 0014 (recently viewed)

## Context
A buyer of computer equipment wants to know whether a product is available before reading the whole page. WooCommerce
prints a stock line only when the shop turns it on and uses plain wording; the themes style it inconsistently, and a
product with two units left looks the same as one with two hundred. WooCommerce already knows the threshold: the
shop-wide "low stock threshold" setting and a per-product override (`get_low_stock_amount()`). Unverified: whether the
client wants exact numbers shown (some shops avoid them), see open question 1.

## Goal
The product page shows a clear stock notice near the price, "In stock", "Only N left" (at or below the WooCommerce
low-stock threshold) or "Out of stock", on all six themes, without a third-party plugin, without JavaScript and without
new settings.

## Non-goals
Notices on catalog cards, back-in-stock subscriptions, reservation timers, stock per variation (the notice follows the
variable product's own status), backorder messaging beyond the plain "Available on backorder".

## Scenarios
- A product with 50 units shows "In stock".
- A product with 2 units, threshold 2 or more, shows "Only 2 left".
- A sold-out product shows "Out of stock" and the add-to-cart button is already absent (WooCommerce behaviour).
- A product that does not manage stock but is marked in stock shows "In stock"; no number is ever invented.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0017-AC1 | Given a product with stock above the threshold, when its page opens, then the notice reads "In stock" with the `in-stock` state | `tests/e2e/stock-notice.spec.js` |
| S0017-AC2 | Given a product at or below the low-stock threshold, when its page opens, then the notice reads "Only N left" with the exact number and the `low` state | `tests/e2e/stock-notice.spec.js` |
| S0017-AC3 | Given a sold-out product, when its page opens, then the notice reads "Out of stock" with the `out` state | `tests/e2e/stock-notice.spec.js` |
| S0017-AC4 | Given a product that does not manage stock and is in stock, when its page opens, then the notice reads "In stock" and shows no number | `tests/e2e/stock-notice.spec.js` |
| S0017-AC5 | Given a variable product, when its page opens, then the notice follows the product's own status and no number from a variation is shown | `tests/e2e/stock-notice.spec.js` |
| S0017-AC6 | Given any theme, when the page is scanned with axe, then there are zero serious or critical violations; state is never colour only (text and an icon), and contrast is at least 4.5:1 | `tests/e2e/stock-notice.spec.js` |
| S0017-AC7 | Given any theme at 390 px, when the notice is shown, then there is no horizontal scroll and the text wraps | `tests/e2e/stock-notice.spec.js` |
| S0017-AC8 | Given the feature, when a product page loads, then no extra script, request or cookie is added | `tests/e2e/stock-notice.spec.js` |
| S0017-AC9 | Given the Ukrainian locale, when the notice is shown, then the wording is Ukrainian with the correct plural ("Залишився 1", "Залишилось 2") | `tests/e2e/stock-notice.spec.js` |

## Design and behaviour
- One line under the price: a small icon (inline SVG, `aria-hidden`) and the text, in a pill or plain text styled per
  theme. Three states: `in-stock` (neutral or green), `low` (amber), `out` (muted red).
- The text is part of the page, not a live region: stock does not change while the visitor reads.
- The default WooCommerce stock line is hidden through the `woocommerce_get_stock_html` filter, so the page does not
  show two stock statements.
- States: all three always render; there is no empty state.

## Data, hooks and interfaces
- Plugin `store-kit`, class `Stock`: pure function `state( $product )` returning `in-stock`, `low`, `out` or
  `backorder` plus the quantity (null unless stock is managed and low), `render( $product )`, shortcode
  `[storekit_stock]`.
- Classic themes opt in with `add_theme_support( 'storekit-stock' )`; the notice prints on
  `woocommerce_single_product_summary` priority 11 (just after the price). Frame places a shortcode block in
  `single-product.html` after the price block and drops the classic hook.
- The threshold comes from `$product->get_low_stock_amount()`; no new option.

## Security and privacy
No data stored or sent. Output escaped; the quantity is cast to an integer.

## Languages
English source strings with proper plurals (`_n`), Ukrainian in the `store-kit` `.po`/`.mo`.

## Performance
Server-rendered, no script, no request. One product object that WooCommerce has already loaded.

## Risks and open questions
1. Showing exact numbers. Recommendation: show "Only N left" only at or below the WooCommerce threshold, and
   never a number above it; a client who dislikes numbers can set the threshold to 0, which turns the "low" state off.
2. Variable products. Recommendation: use the parent's status only, because per-variation stock needs JavaScript
   and the spec stays script-free.
3. Duplicate with the WooCommerce stock line. Recommendation: replace it with this notice (filter), so there is one
   statement.

## Slices
1. Spec approved; `Stock` class with unit tests, theme hook, demo products for each state, AC1 to AC5 on Pure.
2. Styles for volt, folio, mart, norm; accessibility and layout tests (AC6, AC7).
3. Frame (shortcode block), Ukrainian strings with plurals, request check (AC8, AC9), gallery refresh.

## Change log
- 2026-12-10: drafted.
- 2026-12-11: approved by the owner with the three recommendations. Slice 1 adds two demo products to the seed (low stock, uncounted stock).
- 2026-12-11: implemented in three slices. Volt is a dark theme, so its notice uses lighter colours to keep 4.5:1 contrast. Ukrainian plural forms (1, 2 to 4, 5+) were checked against the compiled `.mo`; the e2e test covers the 2-unit form because the seed has no one-unit product.
