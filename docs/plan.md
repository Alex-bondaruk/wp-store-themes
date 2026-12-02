# Plan: template catalog

1. Spike: SCF and Carbon Fields against the needs (ADR 0002). Output: ADR 0003 with the decision.
2. Theme 1 (clean-minimal) as a real WordPress theme: PHP shop templates, `theme.json` tokens, patterns in
   content-only mode, all pages from `docs/pages.md`.
3. `scripts/seed-pages.sh`: creates every page with lorem ipsum and demo products.
4. Core kit: settings page for site-wide data; field registration helper (ADR 0002).
5. Quality: PHPCS, PHPStan, E2E over every page, Lighthouse budget per page type.
6. Themes 2-5 on the same structure, then the preview site (Docker demo with a theme switcher).
7. `scripts/use-theme.sh <slug>` to copy the chosen theme into a project created from `wp-store-base`.
