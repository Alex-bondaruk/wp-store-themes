# Classic theme vs block theme: a comparison for client conversations

Spec: `docs/specs/0010-block-theme.md`. The classic reference is **Pure**; the block theme is **Frame**. Frame reuses the
Pure design tokens, so the differences below come from the technology, not from the looks.

Measured on the local stack (WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.3, Docker, Lighthouse mobile preset, median of
3 runs, same seeded demo data). Numbers are a relative comparison, not a production forecast.

## Summary

| Question | Classic (Pure) | Block (Frame) |
|---|---|---|
| Who can change header, footer, layout | A developer | A manager, in the Site Editor |
| Build effort | Known pattern, mature tooling | Faster pages, but WooCommerce Blocks need workarounds |
| Page speed (product page) | 0.99 | 0.90 (after tuning, see below) |
| Accessibility out of the box | Clean | Three WooCommerce defects to patch |
| Cart and checkout | Shortcodes, regional plugins work | Blocks, regional plugin support must be checked per plugin |
| Long-term direction | Stable, no new features | The platform's direction of travel |

Recommendation: choose **block** when the client wants to edit layouts themselves and has no regional checkout plugin
that needs shortcodes. Choose **classic** when speed on the product page is critical, when a plugin depends on the
shortcode checkout, or when the editing model must stay content-only (ADR 0001).

## Build effort

| Measure | Pure | Frame |
|---|---|---|
| Source files (php, css, js, html, json) | 34 | 32 |
| Lines of those files | 3730 | 2138 |
| CSS shipped (bytes, source) | 45 KB over 5 files | 9.5 KB over 1 file |
| `functions.php` lines | 226 | 216 |
| Commits mentioning the theme | not counted | 19 |

Frame has about 40% fewer lines because WooCommerce Blocks supply the shop, product, cart and checkout markup and most
of the styling. The saving is offset by `functions.php`, which is as long as Pure's: it holds the workarounds below.
The effort moved from writing templates to controlling what WooCommerce Blocks print.

## Editing freedom

- Frame: header, footer, the home page and every pattern-based page are editable in the Site Editor. Templates and
  template parts are stored in the database once edited, so the manager's changes are not in git.
- Pure: layout lives in PHP templates. A manager edits page content only (ADR 0001); layout changes need a developer.
- Trade-off: freedom brings drift. A manager can break the layout, and a theme update no longer overwrites a template
  the manager changed. Decide per client who owns layout.

### Site Editor checklist (S0010-AC6, manual)

Run on a seeded site with Frame active, as an administrator:

1. Appearance, Editor, Patterns, Template parts, Header: change the navigation label order, save, open the home page.
   Expected: the change shows on every page.
2. Same for Footer: edit the copyright text, save, reload any page.
3. Pages, Home: move the "Picks" section above the "Hero" section, save, reload the home page.
4. Appearance, Editor, Templates, Single product: remove the related products block, save, open a product.
5. Appearance, Editor, Styles: change the accent colour, save, reload the shop.
6. Revert each change with "Clear customizations".

Result to record by the owner: pass or fail per step, with the date.

## Performance (measured)

| Page | Pure | Frame |
|---|---|---|
| Home | perf 1.00, FCP 1.5 s, LCP 1.5 s, 79 KB, 15 requests | perf 1.00, FCP 0.8 s, LCP 0.8 s, 112 KB, 20 requests |
| Shop | perf 1.00, FCP 1.5 s, LCP 1.5 s, 82 KB, 16 requests | perf 0.99, FCP 0.8 s, LCP 2.2 s, 124 KB, 22 requests |
| Product | perf 0.99, FCP 1.7 s, LCP 1.7 s, 110 KB, 21 requests | perf 0.90, FCP 0.8 s, LCP 3.5 s, 161 KB, 28 requests |

Total blocking time was at most 14 ms and layout shift 0 on every page of both themes.

What this says:

- Out of the box, Frame's product page scored **0.59** (largest paint 5.2 s, layout shift 0.256). It needed tuning
  before it passed the 0.9 gate; the shop page started at 0.85.
- The causes were render-blocking WooCommerce stylesheets (a dozen small block files, plus the classic WooCommerce
  styles), a gallery image that shifted the layout and was swapped after load by slider, zoom and lightbox scripts.
- The fixes are theme code: drop the classic WooCommerce styles, print small stylesheets inline, reserve the image size,
  switch off the gallery scripts and load the main image eagerly (see `functions.php`).
- After tuning, Frame paints sooner (first paint 0.8 s against 1.5 s) but its product page still carries more weight
  (161 KB, 28 requests against 110 KB, 21) and its largest paint is later (3.5 s against 1.7 s). The product page
  passes the 0.90 gate with no margin.

Conclusion: a block theme can reach the same gate, but only after work that the classic theme did not need, and the
product page is the weakest spot. Re-measure on the production host before promising a number.

## Plugin compatibility

- Both themes run the same plugins in this catalog (WooCommerce, Polylang, Secure Custom Fields, the store-kit plugin).
- Frame's cart and checkout are WooCommerce blocks. The classic themes use the shortcodes. Regional plugins (payment,
  delivery) integrate with the shortcode checkout first (see `scripts/configure.sh`); each one must be checked against
  the block checkout before a client chooses Frame.
- Polylang: block templates are not translated (spec non-goal). Pattern strings are, through `.po` files. Translating
  edited templates needs a later slice (ADR 0005).
- The contact form works in both because it is a shortcode inside a pattern.

## Maintenance cost: what the block approach needs patched

Found while making Frame pass the same gates as the classic themes. Each is a small filter in `functions.php`, but it
must be rechecked after WooCommerce updates.

| Defect | Symptom | Workaround |
|---|---|---|
| Hidden mini-cart drawer is focusable | axe `aria-hidden-focus` | Remove the drawer, link the cart icon to the cart page |
| Product button label differs from its visible text | axe `label-content-name-mismatch` | Rewrite the label to contain the text |
| Optimistic cart update races with navigation | The badge shows 1 but the cart is empty if the visitor leaves before the Store API answers | None in theme code; the E2E helper waits for the batch request |
| Gallery scripts swap the main image | Late largest paint, layout shift | Disable slider, zoom, lightbox; print the image eagerly |
| Classic WooCommerce stylesheets still load | Render-blocking CSS | Filter them out |
| jQuery still required by WooCommerce | Render-blocking script | Defer `jquery-core` (the `jquery` alias cannot take a strategy) |
| Plugin controls have no block hook, and the product template also fires the classic loop hooks | Wishlist and compare buttons appear twice on a card, or not at all on the block product page | Add the controls with `render_block` filters on the product button and add-to-cart form blocks, and remove the plugin's classic hooks (specs 0011 and 0012) |
| A plugin form has no place in the block shop template | The classic `woocommerce_before_shop_loop` hook does not position it | Put a `[storekit_filters]` shortcode block into `archive-product.html`, drop the classic hooks and add the empty message with a block filter (spec 0013); a Site Editor copy of the template would need the same block |
| Plugin sections have no block hook on the product page | The classic `woocommerce_after_single_product_summary` hook does not position them | Put a `[storekit_recent]` shortcode block after the related products in `single-product.html` and drop the classic hook (spec 0014) |
| Template parts do not run shortcodes | A `[storekit_search]` shortcode block in the header pattern prints as plain text | Leave an empty group with a class in the pattern and fill it with a `render_block_core/group` filter (spec 0015) |
| WooCommerce fires `woocommerce_after_single_product` inside the block product template too | The sticky bar would print twice | Remove the classic hook in `drop_classic_control_hooks` and place a `[storekit_sticky_cart]` shortcode block at the end of `single-product.html` (spec 0016) |
| WooCommerce prints its stock line inside the add-to-cart template of the block product page | A second stock statement next to the plugin's notice | One filter (`woocommerce_get_stock_html`) hides it for every theme with `storekit-stock`; Frame also drops the classic hook and places a `[storekit_stock]` shortcode block after the price block (spec 0017) |
| The sale badge block does not use `woocommerce_sale_flash` | Cards would keep "Sale" while the product page shows the percentage | A `render_block_woocommerce/product-sale-badge` filter swaps the visible and the screen-reader text (spec 0018) |

Not measured: how many of these patches the classic themes need. Pure passes the same gates, but its own workarounds were not compared line by line.

## When to recommend which

| Situation | Recommend |
|---|---|
| Client wants to change layout without a developer | Block |
| Client needs the fastest product page | Classic |
| Regional checkout plugin depends on shortcodes | Classic |
| Content-only editing, strict brand control | Classic |
| Client plans to follow WordPress platform features | Block |
| Small shop, few changes after launch | Either; classic is cheaper to keep stable |
