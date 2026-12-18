# Plugin registry

Every plugin that runs on the site is listed here with the reason it exists. A plugin that is not in this table
must not be installed. Adding one follows the `wp-plugin-vetting` skill; the decision is recorded here (and in an ADR
when it is a real trade-off). Pinned versions live in `scripts/plugins.sh`; update both together.

| Plugin | Why | Version | License | Source | Notes |
|---|---|---|---|---|---|
| WooCommerce | Store engine: catalog, cart, checkout, orders (HPOS) | 11.3.1 | GPLv3 | wordpress.org | Required. Our core plugin declares HPOS compatibility. |
| Polylang | Languages (default + second) | 3.9.2 | GPLv3 or later | wordpress.org | Free edition. Translating products needs the paid add-on; remove if the store is single-language. |
| Secure Custom Fields (SCF) | Editor-managed structured fields: repeaters, flexible content, options pages, blocks | 6.9.10 | GPLv2 or later | wordpress.org (`secure-custom-fields`, by WordPress.org) | Free alternative to ACF Pro features; API compatible with ACF. Field groups are registered in code by the core plugin. Not tested with Polylang yet. Remove if not needed. |
| store-kit | Our business logic | 0.1.0 | proprietary (private) | this repo | `wp-plugin-core` skill applies. |

Development tool (not a WordPress plugin, never deployed): Mailpit `v1.34.1` (MIT), a local mail catcher in `docker-compose.yml`.

Removed on purpose: Akismet and Hello Dolly (bundled samples, unused; deleted by `scripts/install.sh`).

## Needs that are open (no plugin chosen yet)

Decide each with the vetting checklist, in the slice where it is needed. Prefer WooCommerce built-ins or our own
code when they are enough.

| Need | Notes |
|---|---|
| Delivery integration | Compare an existing integration with our own using the carrier API |
| Payment acquirer | Depends on the owner's acquirer; must support HPOS |
| SEO and schema | WooCommerce emits basic Product schema; check what is missing before adding a plugin |
| Page cache / object cache | Depends on the hosting choice. A page cache must bypass visitors with a cart (WooCommerce sets the `woocommerce_items_in_cart` cookie and cache plugins honour it): the cart count in the classic themes' header and the signed-in wishlist are rendered on the server, so a cached copy would show someone else's numbers. The cache must also skip the cart, checkout and account pages |
| Backups | Depends on the hosting choice; restore must be tested |
| Security hardening / firewall | Depends on the hosting choice |
| Transactional email (SMTP) | Covered by `store-kit` through environment settings, no plugin (ADR 0007). The provider and DNS records (SPF, DKIM, DMARC) are chosen per client before launch |
| Contact form | Covered by our own form in `store-kit`, no plugin (ADR 0006). Needs working email delivery, see SMTP above |

## Rules

- Source: wordpress.org or the vendor's official site only. No "nulled" or unofficial copies.
- Production and staging run the pinned versions; updates go through staging first.
- Removing a plugin: deactivate, check the site, delete the files and its leftovers (options, tables), then update this table.
