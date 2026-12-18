---
name: wp-classic-theme
description: Rules for the classic (non-block) store themes pure, volt, folio, mart and norm - template hierarchy, assets, escaping, WooCommerce templates, responsiveness, accessibility. Use for any change in wp-content/themes/<slug> of a classic theme.
---

# Classic store themes (PHP)

Pure, Volt, Folio, Mart and Norm are classic themes (PHP templates). Frame is a block theme (`theme.json`, `templates/*.html`, `patterns/`): the template and hooks rules below do not apply to it, the security, i18n, assets and accessibility rules do.

## Boundaries
- Theme = presentation. Business logic, data and integrations live in the `store-kit` plugin. Calls into the plugin are always guarded by `class_exists()` / `function_exists()`: the site must not crash without the plugin.
- Namespace `<Theme>\Theme` (for example `Pure\Theme`), text domain equal to the theme slug, functions in `inc/*.php`; template files (`front-page.php`, `header.php`...) stay thin: markup plus function calls.

## Templates
- Hierarchy: `front-page.php` (home); `woocommerce/*.php` only for genuine WC template overrides (keep to a minimum, they must be maintained across WC updates); everything else through hooks (`woocommerce_after_shop_loop_item_title`, ...) in `inc/woocommerce.php`.
- Global variables in template files are rejected by PHPCS: move them into functions in `inc/`.

## Assets
- Only `wp_enqueue_style/script`, versioned through the theme's `asset_version()`: the theme version in production (identical on every node, so a deploy keeps one asset URL), the file mtime only with `WP_DEBUG`. Bump `Version` in `style.css` when a release changes an asset.
- Fonts follow ADR 0004: the system stack, at most one self-hosted WOFF2 text font within its budget, no CDN. Styles read the `theme.json` tokens (`var(--wp--preset--color--ink)`, `var(--wp--custom--radius--small)`).
- Minimal JS, no jQuery when it can be avoided.

## Security and i18n
- All output is escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`); strings use `__()` / `esc_html__()` with the theme's own domain, **English source** and translations in `languages/<locale>.po` (`scripts/i18n.sh`); `printf` with a `/* translators: */` comment.

## Look and quality
- Tokens come from the design file (`FIGMA_FILE_KEY` in `project.conf`, documented in `docs/`).
- Screenshots at **1440 / 700 / 390** in headless Chrome after every style change; check the filtered page and the empty state too.
- Accessibility: contrast >= 4.5:1, `:focus-visible`, targets >= 44px, semantics, `alt`.
- Specificity: WooCommerce styles (`.woocommerce ul.products li.product`) and its mobile `width:48%` are overridden with selectors at least as strong.
- Page data is real or clearly demo; do not write made-up contacts or legal texts.

## Verification
`composer lint` · `npm run lint` · screenshots · `curl` returns 200 for changed URLs with no PHP notices in the response.
