# Spec 0014: Recently viewed products

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-09
- Approved: 2026-12-09 by the project owner (recommendations in the open questions accepted)
- Related: spec 0011 (wishlist: same storage module and the same product-data route), spec 0012 (compare), ADR 0004
  (no external requests)

## Context
A visitor comparing several products often wants to go back to one seen a few minutes ago. The themes show related
products but nothing about the visitor's own path. The wishlist (spec 0011) already ships a shared browser storage
module (`store.js`) and a public route that returns card data for a list of product IDs, so this feature needs no new
server data. Unverified: whether storing a browsing history in `localStorage` needs consent under the client's
jurisdiction (see open question 1).

## Goal
A visitor sees the last products they opened (up to eight, newest first, without the current one) as a row of cards
under the product page, on all six themes, without a third-party plugin and without any server storage.

## Non-goals
Personalised recommendations, history across devices or accounts, tracking or analytics of what was viewed, a
dedicated page, showing the list on the cart page or the home page.

## Scenarios
- A visitor opens three products one after another; on the third, the first two appear as "Recently viewed".
- The visitor opens the same product again; it moves to the front of the list and is not duplicated.
- A new visitor sees no section at all on the first product page (no empty box).
- A product that was unpublished since the visit silently drops out of the row.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0014-AC1 | Given a visitor who opened products A and B, when product C is opened, then A and B appear as cards, newest first, and C does not | `tests/e2e/recent.spec.js` |
| S0014-AC2 | Given the list, when a product is opened again, then it moves to the front and appears once | `tests/e2e/recent.spec.js` |
| S0014-AC3 | Given nine opened products, when the next page opens, then at most eight are kept | `tests/e2e/recent.spec.js` |
| S0014-AC4 | Given a visitor with no history, when a product page opens, then no "Recently viewed" section is rendered or visible | `tests/e2e/recent.spec.js` |
| S0014-AC5 | Given a product that is no longer published, when the row loads, then it is dropped without an error | `tests/e2e/recent.spec.js` |
| S0014-AC6 | Given any theme, when the product page with the row is scanned with axe, then there are zero serious or critical violations, and the card links are at least 44 px | `tests/e2e/recent.spec.js` |
| S0014-AC7 | Given any theme at 390 px, when the row has eight cards, then the page has no horizontal scroll (the row scrolls inside its container or wraps) | `tests/e2e/recent.spec.js` |
| S0014-AC8 | Given the feature, when a product page loads, then no cookie is set, there are no external requests and no render-blocking script in the head | `tests/e2e/recent.spec.js` |
| S0014-AC9 | Given the Ukrainian locale, when the row is shown, then the heading and labels are Ukrainian | `tests/e2e/recent.spec.js` |

## Design and behaviour
- A section with a heading "Recently viewed" and a list of cards (image, title link, price), the same card the
  wishlist page uses. The section is `hidden` until it has cards, so there is no layout jump for a new visitor.
- The row is a real list; cards are links. No carousel script: a horizontal scroll container on narrow screens
  that is focusable and has an accessible name, or a wrapping grid.
- The current product is recorded on every product page view and excluded from its own row.
- A "Clear history" button in the section empties the list and hides the row.
- States: no history (nothing shown), loading (nothing shown, then the row), error (nothing shown).

## Data, hooks and interfaces
- Plugin `store-kit`, class `Recent`: shortcode `[storekit_recent]`; the product page records its own ID through a
  data attribute on the section, which `recent.js` reads (so no inline script and no extra request for recording).
- Storage: `storekit_recent` in `localStorage` through the shared `store.js`; at most eight IDs.
- Data: the existing public route `store-kit/v1/wishlist-items?ids=` (renamed in the docs as a catalog-items route,
  the path stays so the wishlist keeps working).
- Theme side: classic themes opt in with `add_theme_support( 'storekit-recent' )` and print the section with
  `woocommerce_after_single_product_summary` (priority 25); Frame places it with a render filter after the related
  products block. CSS only otherwise.

## Security and privacy
No personal data is sent. The list never leaves the browser except as product IDs in the request that fetches card
data, which the server validates (`absint`, published products only, at most eight). It is a browsing history on the
visitor's device, so it is documented for the privacy policy.

## Languages
English source strings; Ukrainian in the `store-kit` `.po`/`.mo`.

## Performance
Script loaded only on product pages, deferred, target under 2 KB gzipped. One small request, only when the history is
not empty. No layout shift: the section is hidden until it is filled. Lighthouse thresholds stay met.

## Risks and open questions
1. Consent. A browsing history in `localStorage` may need consent in some jurisdictions. Recommendation: treat it as
   a functional feature the visitor can clear, add a "Clear history" button in the row, and leave the policy wording
   to the client's lawyer; no consent banner is built in this spec.
2. The shared route is named after the wishlist. Recommendation: keep the path and document it as the catalog-items
   route; renaming would break the shipped wishlist.
3. Frame has no hook after its related-products block. Recommendation: a render filter, as for the other controls.

## Slices
1. Spec approved; `Recent` class, shortcode, `recent.js`, theme hook, AC1 to AC5 on Pure.
2. Styles for volt, folio, mart, norm; accessibility and layout tests (AC6, AC7).
3. Frame (render filter), Ukrainian strings, performance and cookie check (AC8, AC9), gallery refresh.

## Change log
- 2026-12-09: drafted.
- 2026-12-09: implemented in three slices. On Frame the row is a shortcode block in `single-product.html`. The no-external-requests check found Gravatar avatars in product reviews on every theme, so the plugin now turns avatars off (`pre_option_show_avatars`); the owner can reverse this.
- 2026-12-09: approved by the owner; the row gets a "Clear history" button (open question 1).
