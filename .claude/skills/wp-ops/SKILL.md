---
name: wp-ops
description: Safe WP-CLI work and operations for store-themes in Docker - plugins, cron, cache, database export/import, search-replace, migrations. Use for any wp command and any change to site data.
---

# WP-CLI and operations

Local commands: `docker compose run --rm wpcli wp <cmd>` (profile `tools`). The production host is not chosen yet - run nothing on production without human confirmation.

## Before any change
1. Which environment? (local / staging / production). Unknown - stop and ask.
2. Target: `--path` (in the container WordPress is at `/var/www/html`), `--url` for multisite.
3. Backup: `wp db export /tmp/backup-$(date +%F-%H%M).sql` **before** anything risky.
4. `wp --info`, `wp core version`, `wp plugin list` to orient yourself.

## High risk (only with explicit confirmation)
`wp db reset`, `wp db import`, `wp search-replace`, mass `wp post delete --force --all`, `wp user delete --reassign`, bulk plugin/theme updates, `docker compose down -v`.

## Search-replace (domain migration)
1. `wp db export` -> 2. `wp search-replace OLD NEW --dry-run --all-tables-with-prefix --report-changed-only` -> 3. review the report -> 4. run for real without `--dry-run` -> 5. `wp cache flush && wp rewrite flush` -> 6. smoke test.
Be extra careful with WooCommerce: serialized settings, sessions, order data; use `--precise`, do not touch blob columns.

## Common tasks
- Plugins/themes: `wp plugin list`, `wp plugin activate <slug>`, `wp theme activate store-themes`.
- Cron: `wp cron event list`; `wp cron event run <hook>` (never "run everything" on production). WooCommerce uses Action Scheduler (WooCommerce > Status > Scheduled Actions).
- Cache: `wp cache flush`, `wp rewrite flush` (after permalink changes).
- HPOS: `wp option get woocommerce_custom_orders_table_enabled`.
- Translations: `scripts/i18n.sh` regenerates `.pot` and compiles `.mo`.

## Scripts and automation
Scripts use `set -euo pipefail`; destructive actions only behind an explicit flag (`--apply`); keep them idempotent (like `scripts/configure.sh`); in CI use read-only commands.

## Common errors
"This does not seem to be a WordPress installation" - wrong `--path` or container. Do not use `--allow-root` unless you must.
