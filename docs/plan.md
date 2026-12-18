# Plan: template catalog

Status as of 2026-12-18.

1. **Done.** Spike of Secure Custom Fields and the alternatives: ADR 0003, the owner chose SCF.
2. **Done.** Theme 1 (Pure) as a real WordPress theme: PHP shop templates, `theme.json` tokens, patterns, all pages
   from `docs/pages.md` (spec 0001).
3. **Done.** `scripts/seed-pages.sh` creates every page, menu, blog post and the demo products.
4. **Done.** Core kit in the `store-kit` plugin: settings page for site-wide data (`StoreKit\Settings`) and the shared
   storefront features (wishlist, compare, filters, and the rest listed in `docs/specs/`).
5. **Done.** Quality: PHPCS, PHPStan, PHPUnit, ESLint/Stylelint, E2E over every page on all six themes, Lighthouse
   budget per page type, spec traceability (`scripts/check-specs.sh`), all in `.github/workflows/ci.yml`.
6. **Done, with a live preview open.** Themes 2 to 5 (Volt, Folio, Mart, Norm), the block theme Frame (spec 0010)
   and the static screenshot gallery (spec 0006). A live preview with a theme switcher is proposed in ADR 0008
   and waits for the owner.
7. **Not built.** A script that copies the chosen theme into a project created from `wp-store-base`. Until it
   exists the theme folder and its `languages/` are copied by hand; write the script (with a spec) when the first
   client picks a theme.
