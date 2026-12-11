# Spec 0018: Sale percentage badge

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-11
- Approved: 2026-12-11 by the project owner (recommendations in the open questions accepted)
- Related: spec 0017 (stock notice: same opt-in and Frame workaround pattern), spec 0016

## Context
Every theme shows WooCommerce's "Sale!" badge on products with a sale price. It says that a product is cheaper, not
by how much, and visitors compare the old and new price in their head. A percentage ("-20%") is the usual signal in
electronics catalogs and costs nothing: both prices are already on the page. WooCommerce has a filter for the badge
(`woocommerce_sale_flash`). Unverified: whether the Frame block theme's own sale badge block honours that filter in
the installed WooCommerce version (see open question 3).

## Goal
The sale badge on cards and on the product page reads "-N%" (the discount against the regular price, rounded to a
whole percent) on all six themes, with no JavaScript and no new settings.

## Non-goals
Per-product badge text, other badges ("New", "Hot"), scheduled sale countdowns, showing the old price differently,
discount on cart lines.

## Scenarios
- A simple product with regular price 1000 and sale price 800 shows "-20%".
- A variable product with sales on some variations shows "Up to -35%" (the largest discount among its variations).
- A product whose discount rounds to 0 percent keeps the plain "Sale" text.
- A product without a sale shows no badge, as before.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0018-AC1 | Given a simple product with regular price 1000 and sale price 800, when its card or page is shown, then the badge reads "-20%" | `tests/e2e/sale-badge.spec.js` |
| S0018-AC2 | Given a variable product with discounted variations, when its card or page is shown, then the badge reads "Up to -N%" with the largest discount | `tests/e2e/sale-badge.spec.js` |
| S0018-AC3 | Given a discount that rounds to 0 percent, when the product is shown, then the badge reads "Sale" | `tests/e2e/sale-badge.spec.js` |
| S0018-AC4 | Given a product without a sale, when it is shown, then no badge is printed | `tests/e2e/sale-badge.spec.js` |
| S0018-AC5 | Given any discount, when the percentage is computed, then it is an integer from 1 to 99 and never negative or above 99 | `tests/Unit/SalePercentTest.php` |
| S0018-AC6 | Given any theme, when a card and a product page with the badge are scanned with axe, then there are zero serious or critical violations and the badge text has 4.5:1 contrast | `tests/e2e/sale-badge.spec.js` |
| S0018-AC7 | Given any theme at 390 px, when the badge is shown on a card, then it does not overlap the product title or cause horizontal scroll | `tests/e2e/sale-badge.spec.js` |
| S0018-AC8 | Given the feature, when a page loads, then no script, external request or cookie is added | `tests/e2e/sale-badge.spec.js` |
| S0018-AC9 | Given the Ukrainian locale, when the badge shows "Up to" or "Sale", then the wording is Ukrainian | `tests/e2e/sale-badge.spec.js` |

## Design and behaviour
- The badge keeps each theme's existing position and colours (they already pass contrast); only its text changes.
- The text is "-20%" with a real minus sign (U+2212), so a screen reader reads it as "minus 20 percent". The element
  keeps the `onsale` class so existing styles and tests stay valid.
- Variable products use the largest discount among variation prices; "Up to" is part of the text.
- States: sale (percentage), sale with a negligible discount ("Sale"), no sale (nothing).

## Data, hooks and interfaces
- Plugin `store-kit`, class `SaleBadge`: pure function `percent( $regular, $sale )` and `label( $product )`, hooked
  to `woocommerce_sale_flash` when the theme has `add_theme_support( 'storekit-sale-percent' )`.
- Frame: if the block badge does not honour the filter, a `render_block` filter on the sale badge block replaces its
  text (as for the other Frame workarounds).

## Security and privacy
No data stored or sent. Output escaped; the percentage is an integer.

## Languages
English source strings ("Sale", "Up to %s"); Ukrainian in the `store-kit` `.po`/`.mo`.

## Performance
Server-rendered; for variable products WooCommerce's cached variation prices are used, so no extra queries.

## Risks and open questions
1. Legal wording. Some countries restrict discount claims unless the regular price was charged recently.
   Recommendation: the badge only restates the two prices shown; the client confirms the pricing practice, and the
   spec adds no logic about price history.
2. Variable products with one discounted variation. Recommendation: "Up to -N%" only when at least one variation is
   on sale, using that variation's discount.
3. Frame's block badge. Recommendation: test it in slice 1 on Pure and decide the Frame approach in slice 3; if the
   filter is not honoured, use the render filter.

## Slices
1. Spec approved; `SaleBadge` class with unit tests (AC5), demo products with sale prices of each kind, AC1 to AC4 on Pure.
2. Colour and layout checks for volt, folio, mart, norm (AC6, AC7).
3. Frame, Ukrainian strings, request check (AC8, AC9), gallery refresh.

## Change log
- 2026-12-11: drafted.
- 2026-12-11: approved by the owner with the three recommendations. Slice 1 adds a 35% variation to the variable demo product and a tiny-sale demo product to the seed.
- 2026-12-11: implemented in three slices. Open question 3 answered: the block badge ignores `woocommerce_sale_flash`, so a block render filter swaps its text. The two extra demo products pushed the catalog to a second page, which showed that Frame's block pagination had targets under 44 px; fixed in the theme CSS.
