---
name: wp-rest-api
description: Custom REST endpoints of the store-kit plugin - routes, schemas, permissions, authentication, responses; plus the boundary with WooCommerce REST. Use when the plugin exposes or consumes REST.
---

# REST API in store-kit

## Existing routes
Both are public, read-only GET routes in the namespace `store-kit/v1`, registered by `StoreKit\Wishlist` and `StoreKit\Suggest`:
- `/wishlist-items?ids=1,2,3` returns catalog data of the listed products (also used by the compare bar and page). Only published products without a password pass `Wishlist::is_listable()`; at most `Wishlist::MAX_ITEMS` IDs.
- `/search-suggestions?q=...` returns up to a few visible products for a query of two or more characters, cached for a minute.

Front-end code must build their addresses with the URL API (`storekit-store`'s `withQuery()`), never by string concatenation: with plain permalinks `rest_url()` already contains a query (`/?rest_route=...`). A new route follows the rules below and gets a unit test of its permission and data rules.

## Registration
- Namespace `store-kit/v1` (not `wp/*`, not `wc/*`). `register_rest_route()` on `rest_api_init`; anything non-trivial gets a controller class.
- `permission_callback` is **mandatory**: a public route says `__return_true` explicitly (and ask whether it should really be public); a private one uses `current_user_can()` with a specific capability, not merely "logged in".
- Methods are `WP_REST_Server::READABLE/CREATABLE/EDITABLE/DELETABLE`. Respond with `rest_ensure_response()` / `WP_REST_Response`; errors are `WP_Error` with a `status`; never `wp_send_json()`.

## Arguments
- `args`: `type`, `default`, `required`, `validate_callback`, `sanitize_callback`; read only from `WP_REST_Request`, never from `$_GET/$_POST`.
- If you override `sanitize_callback`, the built-in schema validation does not run - call `rest_validate_request_arg`.
- Describe a `schema` (`get_item_schema`); it becomes documentation via OPTIONS.

## Authentication
- Front end of the site: cookie + `X-WP-Nonce` header (action `wp_rest`).
- External clients: Application Passwords over HTTPS. Authorization is by capability, not just by being signed in.

## Responses and data
- Never remove core fields, only add (`register_rest_field`). Meta goes through `register_post_meta` with `show_in_rest` (a schema for object/array).
- Pagination: `per_page` <= 100, headers `X-WP-Total`, `X-WP-TotalPages`.
- Do not expose private data (orders, addresses) without a permission check.

## WooCommerce
WC has its own REST (`wc/v3`) and Store API (`wc/store/v1`); this skill does not cover them - see the WooCommerce docs. Do not duplicate what WC already provides.

## Diagnostics
- 404: `rest_api_init` did not run / route error / pretty permalinks off (temporarily `?rest_route=`).
- 401/403: missing nonce/authentication or an over-strict `permission_callback`.
- Check: `curl http://localhost:8080/wp-json/store-kit/v1/...` (port from `WP_PORT` in `.env`); `OPTIONS` returns the schema; access rules are covered in `tests/Unit` (Brain Monkey) plus a manual anonymous/customer/admin check.
