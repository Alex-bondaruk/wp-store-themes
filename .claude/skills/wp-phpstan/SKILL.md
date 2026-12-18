---
name: wp-phpstan
description: Static analysis (PHPStan) for store-themes - setup, WordPress/WooCommerce stubs, baseline, fixing with types. Use when adding PHPStan, when it reports errors, and when the baseline grows.
---

# PHPStan in store-themes

**Status: configured** (level 5, no baseline, runs in CI as the `PHPStan` job; `composer phpstan`). `phpstan/extension-installer` is deliberately not used: `phpstan.neon.dist` includes the WordPress extension explicitly. This skill is the rules for keeping it green.

## Setup (already done; kept for rebuilding or raising the level)
1. Dependencies: `composer require --dev phpstan/phpstan szepeviktor/phpstan-wordpress php-stubs/woocommerce-stubs`.
2. `phpstan.neon.dist`:
```neon
includes:
    - vendor/szepeviktor/phpstan-wordpress/extension.neon
parameters:
    level: 5
    paths:
        - wp-content/plugins/store-kit
        # Add each new theme here.
        - wp-content/themes/pure
        - wp-content/themes/volt
        - wp-content/themes/folio
        - wp-content/themes/mart
        - wp-content/themes/norm
        - wp-content/themes/frame
    excludePaths:
        - wp-content/plugins/store-kit/languages
        - wp-content/themes/*/languages
    bootstrapFiles:
        - vendor/php-stubs/woocommerce-stubs/woocommerce-stubs.php
```
   **Verify the stub paths** against the real `vendor/` layout - do not guess.
3. Composer script `"phpstan": "phpstan analyse --memory-limit=1G"`, a step in `.github/workflows/ci.yml` and in `.githooks/pre-commit` (if fast enough).
4. Start at a lower level and raise it; each level bump is its own commit.

## Rules
- Fix with **types**, not by ignoring: `@param` / `@return` with array shapes, `WP_REST_Request<...>`, `@var` for query results.
- `ignoreErrors` entries are narrow (a regex for a specific class/message) with a comment explaining why; broad ones are forbidden.
- The baseline is only for inherited errors, to ratchet down; **new errors are never added to the baseline**; `--generate-baseline` is its own commit with an explanation.
- Stub versions match the runtime (WP 7.x, WC 11.x); after version changes re-check them.

## Common problems
- "Class/function not found": stubs are not loaded (`bootstrapFiles` / `scanFiles`) - do not silence the error.
- Far too many errors: narrow `paths`, lower `level`.
- Out of memory: `--memory-limit`.

## Verification
`composer phpstan` is green locally and in CI; the baseline did not grow (`git diff --stat phpstan-baseline.neon`).
