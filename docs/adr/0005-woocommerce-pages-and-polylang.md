# ADR 0005: WooCommerce pages and products in a second language

- Status: **Proposed** (needs an owner decision, it involves a paid plugin)
- Date: 2026-12-03
- Owner: project owner

## Context

Checked on the Pure theme with Polylang 3.9.2 (free) and WooCommerce 11.3.1:
- `/en/shop/` and `/en/my-account/` render in English (the theme strings are translated), but they are the same
  page as the Ukrainian one, with the same Ukrainian-language WooCommerce texts where WooCommerce has no English
  string loaded.
- `/en/cart/` and `/en/checkout/` redirect to the Ukrainian pages: WooCommerce finds them by a single page ID
  stored in an option, and free Polylang does not map those options per language.
- Products are not translatable (`post_types` of Polylang is empty), so an English visitor sees Ukrainian titles.
- Menu items that point to these pages are therefore shared between the languages.

## Options

1. **Polylang for WooCommerce** (paid add-on): translates the shop, cart, checkout and account pages, products,
   attributes and order emails. Cost: a yearly licence per site. Fits the catalog as a "multilingual" feature.
2. **Another multilingual plugin** (WPML, TranslatePress, Weglot): all paid or with a service dependency, and each
   needs its own `wp-plugin-vetting` pass. Not better than option 1 for a Polylang-based stack.
3. **Single-language template** (no WooCommerce translation): the demo shows the shop in one language and the
   marketing pages in two. Free, honest in the demo, but not a selling point for multilingual clients.

## Recommendation

Option 3 for the catalog now (clients choose the languages they need), and option 1 per project when a client needs
a multilingual shop. Do not work around it in the theme: custom page-ID filters break on WooCommerce updates.

## Consequences

- The seed script keeps WooCommerce pages in the default language only; English menus link to them as they are.
- Theme strings are translated regardless, so a client's translation of the shop stays a content task.
- Revisit if the owner buys the add-on (add it to `docs/plugins.md` after `wp-plugin-vetting`).
