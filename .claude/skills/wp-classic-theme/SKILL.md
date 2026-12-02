---
name: wp-classic-theme
description: Rules for the store-themes classic (non-block) theme - template hierarchy, assets, escaping, WooCommerce templates, responsiveness, accessibility. Use for any change in wp-content/themes/store-themes.
---

# store-themes theme (classic, PHP)

The external WordPress skills describe block themes (`theme.json`, `templates/*.html`); that does **not** apply to us. These are the rules for a classic theme.

## Boundaries
- Theme = presentation. Business logic, data and integrations live in the `store-kit` plugin. Calls into the plugin are always guarded by `class_exists()` / `function_exists()`: the site must not crash without the plugin.
- Namespace `StoreThemes\Theme`, text domain `store-themes`, functions in `inc/*.php`; template files (`front-page.php`, `header.php`...) stay thin: markup plus function calls.

## Templates
- Hierarchy: `front-page.php` (home); `woocommerce/*.php` only for genuine WC template overrides (keep to a minimum, they must be maintained across WC updates); everything else through hooks (`woocommerce_after_shop_loop_item_title`, ...) in `inc/woocommerce.php`.
- Global variables in template files are rejected by PHPCS: move them into functions in `inc/`.

## Assets
- Only `wp_enqueue_style/script` with a `filemtime` version; fonts are self-hosted (`assets/fonts`, check the font license), no CDN; styles use `--pure-*` CSS variables.
- Minimal JS, no jQuery when it can be avoided.

## Security and i18n
- All output is escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`); strings use `__()` / `esc_html__()` with the `store-themes` domain, **English source** and translations in `languages/<locale>.po` (`scripts/i18n.sh`); `printf` with a `/* translators: */` comment.

## Look and quality
- Tokens come from the design file (`FIGMA_FILE_KEY` in `project.conf`, documented in `docs/`).
- Screenshots at **1440 / 700 / 390** in headless Chrome after every style change; check the filtered page and the empty state too.
- Accessibility: contrast >= 4.5:1, `:focus-visible`, targets >= 44px, semantics, `alt`.
- Specificity: WooCommerce styles (`.woocommerce ul.products li.product`) and its mobile `width:48%` are overridden with selectors at least as strong.
- Page data is real or clearly demo; do not write made-up contacts or legal texts.

## Verification
`composer lint` · `npm run lint` · screenshots · `curl` returns 200 for changed URLs with no PHP notices in the response.
