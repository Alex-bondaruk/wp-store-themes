# Spec 0013: Catalog filters

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-09
- Approved: 2026-12-09 by the project owner (recommendations in the open questions accepted)
- Related: spec 0012 (compare, the demo attributes), spec 0010 (block theme), `docs/pages.md`, ADR 0004 (no
  external requests)

## Context
Every theme lists products on the shop page and in category archives, but a visitor can only sort and page. Spec-heavy
catalogs (equipment, electronics) need narrowing by price, category and attributes. WooCommerce already understands
the query arguments `min_price`, `max_price`, `product_cat` and `filter_<attribute>` for global attributes, so the
filtering itself is core behaviour; what is missing is a form in each theme.

Verified: the demo products from spec 0012 carry attributes (memory, screen size, colour), but they are per-product
(local) attributes. WooCommerce filters only global attributes (taxonomies `pa_*`), so those demo attributes cannot
be filtered as they are. Unverified: whether Frame's WooCommerce product filter blocks meet the accessibility and
performance gates; the block approach for Frame is a decision below.

## Goal
A visitor can narrow the product list on the shop and category pages by price range, category and attribute values,
see which filters are active, clear them, and share the filtered address, on all six themes, without a third-party
plugin.

## Non-goals
Live (AJAX) filtering without a page load, saved filters, search inside the filter, filtering by rating or stock,
a filter widget area (the filter lives in the page, not in a sidebar), SEO rules for filtered addresses beyond
a `noindex` hint.

## Scenarios
- A visitor opens the shop, picks "16 GB" under Memory and a maximum price, applies, and sees only matching products
  with the active filters listed above the products.
- The visitor removes one active filter chip; the list widens; "Clear all" returns to the full list.
- No product matches: the page says so and offers to clear the filters.
- On a phone the filter sits in a collapsible panel above the list; it is usable with a keyboard and a screen reader.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0013-AC1 | Given the shop page, when the filter form is submitted with a maximum price, then only products at or below it are listed and the address carries the filter | `tests/e2e/filters.spec.js` |
| S0013-AC2 | Given the shop page, when an attribute value is chosen, then only products with that value are listed | `tests/e2e/filters.spec.js` |
| S0013-AC3 | Given active filters, when the page loads, then each is listed as a removable item and "Clear all" returns the full list | `tests/e2e/filters.spec.js` |
| S0013-AC4 | Given filters that match nothing, when the page loads, then an empty message with a clear-filters link is shown | `tests/e2e/filters.spec.js` |
| S0013-AC5 | Given a category page, when filters are applied, then the category stays and the result stays inside it | `tests/e2e/filters.spec.js` |
| S0013-AC6 | Given any theme, when the shop with and without active filters is scanned with axe, then there are zero serious or critical violations and the controls are at least 44 px | `tests/e2e/filters.spec.js` |
| S0013-AC7 | Given any theme at 390 px, when the shop is open with the filter panel expanded, then the page has no horizontal scroll | `tests/e2e/filters.spec.js` |
| S0013-AC8 | Given a filtered address, when the page loads, then there are no external requests, no render-blocking script in the head, and the filter works with JavaScript disabled | `tests/e2e/filters.spec.js` |
| S0013-AC9 | Given the Ukrainian locale, when the shop is open, then the filter labels and messages are Ukrainian | `tests/e2e/filters.spec.js` |
| S0013-AC10 | Given a filtered address, when the page loads, then it carries a `noindex` robots hint, and the plain list does not | `tests/e2e/filters.spec.js` |

## Design and behaviour
- The filter is a real `<form method="get">` inside a `<details>` panel with a visible summary "Filters"; it works
  without JavaScript. At wide widths a tiny deferred script opens the panel; without it the panel is a closed
  `<details>` that still works.
- Groups are `<fieldset>` with a `<legend>`: price (two number inputs), categories, one group per filterable
  attribute (checkboxes). Every control has a visible label and is at least 44 px.
- Active filters are a list of links ("remove"), each with an accessible name that says what it removes.
- Counts next to values are not shown in the first version (they need extra queries; see Performance).
- States: no filters, filters active, no results, filters on a category archive.

## Data, hooks and interfaces
- Plugin `store-kit`, class `Filters`: shortcode `[storekit_filters]` and a function that returns the markup; the
  theme prints it with `woocommerce_before_shop_loop` (classic themes, priority 15) after opting in with
  `add_theme_support( 'storekit-filters' )`.
- The form submits WooCommerce's own arguments (`min_price`, `max_price`, `product_cat`, `filter_<slug>` with
  `query_type_<slug>=or`), so no custom query code is needed for the result list.
- Filterable attributes are the global attributes that have terms used by published products.
- Seed: the demo seed switches memory, screen size and colour to global attributes (`pa_memory`, `pa_screen-size`,
  `pa_colour`), so the compare table keeps working and the filter has terms.
- Theme side: CSS only; Frame places the form through a render filter, as for the compare control.

## Security and privacy
Read-only GET form, no nonce needed. Arguments are read through WooCommerce's query and sanitised again where the
plugin reads them (`absint`, `wc_clean`, `sanitize_key`, whitelist against existing attribute taxonomies). Output is
escaped. No personal data is stored or sent.

## Languages
English source strings; Ukrainian in the `store-kit` `.po`/`.mo`. Attribute and category names come from
WooCommerce and Polylang.

## Performance
No script is needed for the base behaviour. Term lists are read once per request and cached in a transient keyed by
the catalog's last-modified time. No counts in the first version. Lighthouse thresholds stay met.

## Risks and open questions
1. Local versus global attributes. A real store must define its filterable attributes as global ones. Recommendation:
   switch the demo seed to global attributes and document it for client onboarding.
2. Frame ships its own product filter blocks. Recommendation: use the same plugin form through a render filter so
   all six themes behave and test identically; revisit the core blocks when they pass the accessibility gate.
3. Filtered addresses create many near-duplicate pages. Recommendation: add `noindex` on filtered results (a robots
   meta through `wp_robots`) and leave canonical handling to the SEO plugin if one is chosen later.
4. Counts per value are useful but cost queries. Recommendation: leave out of the first version.

## Slices
1. Spec approved; `Filters` class, shortcode, global demo attributes, theme hook, AC1 to AC5 on Pure.
2. Styles for volt, folio, mart, norm; accessibility and layout tests (AC6, AC7); `noindex` for filtered results.
3. Frame (render filter), Ukrainian strings, performance and no-JavaScript checks (AC8, AC9), gallery refresh.

## Change log
- 2026-12-09: drafted.
- 2026-12-09: approved by the owner.
- 2026-12-09: implemented in three slices. On Frame the form is a shortcode block in `archive-product.html` (a Site Editor copy of the template needs the same block); recorded in `docs/comparison-classic-vs-block.md`.
- 2026-12-09: added S0013-AC10 (noindex on filtered results), which the approved risks section already asked for.
