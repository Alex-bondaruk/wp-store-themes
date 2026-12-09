# Spec 0011: Wishlist

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-09
- Approved: 2026-12-09 by the project owner (recommendations in the open questions accepted)
- Related: `docs/pages.md` (wishlist listed as "later phase"), spec 0012 (compare), ADR 0004 (no external requests),
  the `store-kit` plugin

## Context
Clients ask for a "favourites" list. The page set in `docs/pages.md` lists the wishlist as a later phase and every
theme spec excludes it. The catalog has six themes (five classic, one block); the shared logic lives in the
`store-kit` plugin, so one implementation can serve all of them. Unverified: how many clients need a server-side
list for logged-in customers rather than a browser-only list.

## Goal
A visitor can mark products as favourites from the catalog and the product page, see them on a "Wishlist" page and
remove them, on all six themes, without a third-party plugin.

## Non-goals
Sharing a list by link, e-mail reminders or price alerts, several named lists, synchronising a guest list with an
account after login (see open question 2), wishlist analytics, a block-editor block (the shortcode is enough; the
block theme uses it inside a pattern).

## Scenarios
- A guest clicks the heart on a product card; the heart fills and the header counter shows 1; after a reload both stay.
- The guest opens the Wishlist page, sees the product with price and an add-to-cart button, and removes it.
- A guest with an empty list opens the page and sees an empty state with a link to the shop.
- A logged-in customer's list is kept in their account and follows them to another browser.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0011-AC1 | Given a product card or product page, when a guest clicks the wishlist button, then it shows the pressed state and the counter increases | `tests/e2e/wishlist.spec.js` |
| S0011-AC2 | Given a product in the list, when the page is reloaded, then the button and counter keep their state | `tests/e2e/wishlist.spec.js` |
| S0011-AC3 | Given the Wishlist page, when it is opened with products in the list, then each shows title, price, an add-to-cart button and a remove button | `tests/e2e/wishlist.spec.js` |
| S0011-AC4 | Given the Wishlist page with an empty list, when it is opened, then an empty state links to the shop | `tests/e2e/wishlist.spec.js` |
| S0011-AC5 | Given a logged-in customer, when they add a product, then it is stored in their account and appears after login in a new browser context | `tests/e2e/wishlist.spec.js` |
| S0011-AC6 | Given any theme, when the shop, product and Wishlist pages are scanned with axe, then there are zero serious or critical violations, and the button and counter are at least 44 px | `tests/e2e/a11y.spec.js` |
| S0011-AC7 | Given any theme at 390 px, when the Wishlist page loads, then there is no horizontal scroll | `tests/e2e/layout.spec.js` |
| S0011-AC8 | Given the wishlist code, when the request log of a page is inspected, then there are no external requests and no render-blocking script in the head | `tests/e2e/performance.spec.js` |
| S0011-AC9 | Given the Ukrainian locale, when the Wishlist page is opened, then the strings are Ukrainian | `tests/e2e/pages.spec.js` |

## Design and behaviour
- The button is a real `<button>` with `aria-pressed` and an accessible name that includes the product name. The
  counter in the header is a link to the Wishlist page and is announced politely when it changes.
- States: empty, filled, removing. A removed product disappears without a full page reload.
- Each theme styles the button and the page with its own tokens; markup is shared and comes from the plugin.
- Figma: none yet. Wishlist is shown in the existing card and header; no new visual direction.

## Data, hooks and interfaces
- Plugin `store-kit`, class `Wishlist`: shortcode `[storekit_wishlist]` (page content), button output through the
  WooCommerce hooks `woocommerce_after_shop_loop_item` and `woocommerce_single_product_summary`; block themes place the
  same output in a pattern.
- Guests: the list of product IDs in the browser (`localStorage`), a small deferred script, no cookie.
- Logged in: user meta `storekit_wishlist` (array of product IDs), updated through an authenticated AJAX action.
- Seed: `scripts/seed-pages.php` creates the Wishlist page (slug `wishlist`) and adds it to the footer menu.
- A theme opts in with `add_theme_support( 'storekit-wishlist' )` once it styles the button and the page; until then
  the plugin prints no button and no counter, so unfinished themes keep passing their gates.
- Theme side: CSS only; Frame adds the pattern and the header counter in `patterns/header.php`.

## Security and privacy
- The guest list never leaves the browser, so no personal data is stored on the server for guests.
- The account list is user meta of the logged-in user; the AJAX action checks a nonce and the current user and
  accepts only IDs of published products (`absint`, `get_post_status`). Output is escaped.
- The privacy policy text (client supplied) must mention the stored list; the plugin registers a personal-data
  eraser and exporter for the user meta.

## Languages
English source strings; Ukrainian in `store-kit` `.po`/`.mo`. Polylang: the Wishlist page is one page per language,
and product titles come from the translated products.

## Performance
One small deferred script (target under 3 KB gzipped), loaded only where a button or the page exists; no extra
requests for guests. Gates: Lighthouse thresholds from `lighthouserc.json` stay met on home, shop and product.

## Risks and open questions
1. Server-side list for all customers or browser-only? Recommendation: browser-only for guests and user meta for
   logged-in customers (as specified).
2. Merge the guest list into the account on login? Recommendation: not in the first version; adds conflict rules and
   a second code path.
3. Frame's block product collection has no hook for the button. Recommendation: add the button through a render filter
   on the product-button block, like the existing label filter, and record the cost in the comparison document.

## Slices
1. Done: spec approved; plugin class, script, shortcode, page seed, tests for AC1 to AC4 on Pure.
2. Done: logged-in storage, privacy exporter and eraser, AC5 (demo customer `demo-customer` in `scripts/seed-demo.php`).
3. Done: styles and header counter for volt, folio, mart, norm; accessibility and layout tests (AC6, AC7).
4. Done (gallery refresh in a separate commit): Frame (render filters), Ukrainian strings, performance check (AC8, AC9), gallery refresh.

## Change log
- 2026-12-09: drafted.
- 2026-12-09: approved by the owner.
- 2026-12-09: themes opt in with theme support, so the button never appears unstyled (slice 1).
- 2026-12-09: implemented; CI green for 4d6dcc2 (all six E2E jobs).
