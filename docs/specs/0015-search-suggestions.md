# Spec 0015: Search suggestions

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-09
- Approved: 2026-12-09 by the project owner (recommendations in the open questions accepted)
- Related: spec 0011 (the product-data card format), spec 0012 and 0014 (same plugin and opt-in pattern), ADR 0004
  (no external requests)

## Context
Verified in the code: Pure, Volt and Folio show a search icon in the header that links to an empty search page
(`/?s=&post_type=product`); Mart and Norm print WordPress's `get_search_form()` in the header; Frame's header pattern
describes a search but the search page is the only place to type a query. Nowhere does a visitor see matching
products while typing. The search results page itself works (S0001-AC1).

## Goal
A visitor who types two or more characters in the header search sees up to six matching products (image, name,
price) and a "see all results" link, and can pick one with the mouse, touch or keyboard, on all six themes, without a
third-party plugin and without a page load for each keystroke.

## Non-goals
Typo tolerance or ranking beyond WordPress's own search, search analytics, search history, searching posts or pages
(products only), category suggestions, a full-screen search overlay.

## Scenarios
- A visitor types "dem"; a list shows matching products; choosing one opens the product page.
- Pressing Enter without choosing a suggestion opens the normal search results page.
- No product matches: the list says so and still links to the full results page.
- With JavaScript disabled the field is an ordinary search form that opens the results page.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0015-AC1 | Given the header search, when two characters are typed, then up to six matching products appear with image, name and price | `tests/e2e/suggest.spec.js` |
| S0015-AC2 | Given one character, when it is typed, then no request is sent and no list is shown | `tests/e2e/suggest.spec.js` |
| S0015-AC3 | Given a list of suggestions, when the arrow keys, Enter and Escape are used, then the highlighted item opens, and Escape closes the list and keeps the typed text | `tests/e2e/suggest.spec.js` |
| S0015-AC4 | Given a query that matches nothing, when it is typed, then a "no products found" message and a link to all results are shown | `tests/e2e/suggest.spec.js` |
| S0015-AC5 | Given JavaScript is disabled, when the form is submitted, then the normal search results page opens | `tests/e2e/suggest.spec.js` |
| S0015-AC6 | Given any theme, when the header search with an open list is scanned with axe, then there are zero serious or critical violations, the controls are at least 44 px, and the field exposes the combobox pattern (`role`, `aria-expanded`, `aria-controls`, `aria-activedescendant`) | `tests/e2e/suggest.spec.js` |
| S0015-AC7 | Given any theme at 390 px, when the list is open, then the page has no horizontal scroll and the list stays inside the viewport | `tests/e2e/suggest.spec.js` |
| S0015-AC8 | Given the feature, when a query is typed, then the only request goes to the site's own address, at most one request is in flight (earlier ones are cancelled) and the script is deferred | `tests/e2e/suggest.spec.js` |
| S0015-AC9 | Given the Ukrainian locale, when suggestions are shown, then the labels and messages are Ukrainian | `tests/e2e/suggest.spec.js` |

## Design and behaviour
- ARIA 1.2 combobox: the input has `role="combobox"`, `aria-autocomplete="list"`, `aria-expanded`, `aria-controls`
  and `aria-activedescendant`; the list is a `role="listbox"` with `role="option"` items; a visually hidden live
  region announces the number of results.
- Requests start after 250 ms of no typing and the earlier request is aborted; a query shorter than two characters
  sends nothing.
- Without JavaScript the markup is a normal `<form role="search" method="get" action="/">` with `post_type=product`.
- The suggestion row reuses the product card data (image, name, price); the last row links to the full results.
- States: idle, typing (no list yet), results, no results, error (the list closes and the form still works).

## Data, hooks and interfaces
- Plugin `store-kit`, class `Suggest`: shortcode `[storekit_search]` and a function that returns the form markup; REST
  route `store-kit/v1/search-suggestions?q=` (public, read only) that returns at most six published products using
  the WordPress product search (`WP_Query` `s`), with image, name, URL and price.
- Script `suggest.js`, deferred, loaded only where the form is rendered.
- Themes opt in with `add_theme_support( 'storekit-search' )` and print the form in the header: Mart and Norm replace
  `get_search_form()`, Pure, Volt and Folio turn the icon into a disclosure that opens the field, Frame adds the
  form to its header pattern.

## Security and privacy
Read only, no nonce. The query is cleaned with `sanitize_text_field`, capped in length (60 characters), and the
route is rate limited by caching the result of a query for a minute (transient keyed by the query and language).
Output is escaped; the route returns only catalog data. The query text is not stored or logged by the plugin.

## Languages
English source strings; Ukrainian in the `store-kit` `.po`/`.mo`. The product search runs in the current language.

## Performance
Script under 3 KB gzipped, loaded on every page that has the header form. One request per pause in typing, answered
from a one-minute cache; the query is limited to six products and the `fields` needed. Lighthouse thresholds stay
met (the script is deferred and idle until the field gets focus).

## Risks and open questions
1. Three themes have only a search icon. Recommendation: turn the icon into a button that opens a search panel in the
   header (`aria-expanded`), instead of leaving the icon as a link to an empty page.
2. WordPress's built-in search is basic (no typo tolerance, searches title, excerpt and content). Recommendation: keep
   it; an external search service would break the no-external-requests rule and is out of scope.
3. The public route can be hit by bots. Recommendation: the one-minute cache and the six-item limit are enough for
   now; revisit if the access log shows abuse.
4. Searching by SKU is useful for equipment stores. Recommendation: include the SKU in the match in a later spec.

## Slices
1. Spec approved; `Suggest` class, route, `suggest.js`, shortcode, Mart (a form already exists) and its AC1 to AC5.
2. The other themes: Norm, then the disclosure panel for Pure, Volt and Folio; accessibility and layout tests (AC6,
   AC7).
3. Frame (header pattern), Ukrainian strings, performance and request checks (AC8, AC9), gallery refresh.

## Change log
- 2026-12-09: drafted.
- 2026-12-09: approved by the owner.
- 2026-12-09: implemented in three slices. Frame shows a search row under its header (no panel); Pure, Volt and Folio open the panel from the icon only when JavaScript runs, because the search page of those themes has no form in its content. Recorded in `docs/comparison-classic-vs-block.md`.
