---
name: wp-plugin-core
description: Rules for developing the store-kit plugin - structure, hooks, lifecycle, security, data and cron, WooCommerce (HPOS) compatibility. Use for any change in wp-content/plugins/store-kit.
---

# store-kit plugin

Namespace `StoreKit`, text domain `store-kit`, PHP 8.1+. The theme stays out of here, and vice versa.

## Structure
- One bootstrap `store-kit.php` with the plugin header; no heavy code at file load - only `require` of classes and hook registration.
- Logic in classes `includes/class-*.php`, hooks registered in a static `init()`; admin code under `is_admin()` or admin hooks.
- Pure logic (selection, formatting, rules) in separate classes that do not depend on global WP state, so Brain Monkey can test them (`tests/Unit`). New logic without a test is not accepted.

## Lifecycle
- `register_activation_hook` / `register_deactivation_hook` only at the top level of the main file, never inside another hook.
- Seeding code (categories, attributes, options) is idempotent: running it again duplicates nothing.
- Uninstall: `uninstall.php` guarded by `WP_UNINSTALL_PLUGIN`, removing only the plugin's own data. The plugin never deletes store products or orders.
- Flush rewrite rules only after they are registered.

## Security (checklist for every form, AJAX handler, REST route)
1. Input: read explicit keys, not the whole `$_POST`; `wp_unslash()` -> sanitize (`sanitize_text_field`, `absint`, `sanitize_email`...).
2. A nonce protects against CSRF but **does not authorize**: always pair it with `current_user_can()`.
3. `wp_ajax_nopriv_*` traffic is hostile: no private data in the response.
4. Output is escaped by context: `esc_html`, `esc_attr`, `esc_url`, `esc_textarea`; JSON via `wp_json_encode`.
5. SQL only via `$wpdb->prepare` or WP/WC APIs; raw queries in loops are forbidden.
6. After touching sensitive code, run the `wp-security-auditor` agent.

## Data
- Small configuration: Options API. Custom tables only via an ADR (`docs/adr/`), with a schema version and an upgrade path.
- Cron/Action Scheduler: handlers are idempotent (they may run twice or late) and have a manual trigger through WP-CLI.

## Internationalization
Source strings are English (`__( 'Add to cart', 'store-kit' )`); translations live in `languages/store-kit-<locale>.po`. After changing strings run `scripts/i18n.sh` and commit the `.pot`, `.po` and `.mo`.

## WooCommerce
- The plugin must work without WC (check `class_exists( 'WooCommerce' )`, never assume it is there).
- Orders only through the CRUD API (`wc_get_order()`, `$order->get_*()`), never `get_post_meta` / `wp_posts`: HPOS is enabled in the store.
- HPOS compatibility is declared in `Compat::declare_hpos()` on `before_woocommerce_init`. If the plugin ever touches orders directly, revisit that declaration.
- Checkout fields work only with the classic shortcode checkout (the block checkout ignores `woocommerce_checkout_fields`).

## Verification
`composer lint` · `composer test` · activation without fatals or notices (`docker compose run --rm wpcli wp plugin deactivate store-kit`, then `activate`) · `scripts/configure.sh` twice in a row.
