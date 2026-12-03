# Spec 0001: Theme "Pure" (clean minimal), full page set

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-02
- Related: `docs/adr/0001-content-editing-model.md`, `docs/adr/0003-custom-fields-spike-result.md`, `docs/pages.md`, `docs/plan.md`; static prototype `templates/clean-minimal/`

## Context
The catalog needs real WordPress + WooCommerce themes that can be shown to prospective clients and then used as the
start of a client project. The static prototype shows only a home page. Content managers must edit content without
breaking layout (ADR 0001); the site must be fast.

## Goal
A working WordPress theme "Pure" (clean minimal direction) with every page of `docs/pages.md`, default lorem ipsum
content created by a script, content editable through patterns in content-only mode, passing accessibility,
performance and E2E checks on a seeded demo site.

## Non-goals
Real copy, photos and legal texts (client supplied); payment, delivery and Nova Poshta integrations; wishlist and
compare (planned for a later phase, skipped now); the other four directions (separate specs); Polylang and translations of the theme (later slice); a visual
page builder.

## Scenarios
- A prospect opens the demo, walks through home, catalog, product, cart, checkout, account and company pages.
- A content manager edits the hero text and image on the home page, and the FAQ, without touching layout.
- A developer starts a client project: copies the theme, changes tokens in `theme.json`, replaces lorem ipsum.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0001-AC1 | Given the seeded demo site, when each page of `docs/pages.md` is requested, then it returns 200 and renders its own template | `tests/e2e/pages.spec.js` |
| S0001-AC2 | Given the catalog, when a visitor opens a product card and adds it to the cart, then the header cart count updates without reload and the cart lists it | `tests/e2e/catalog-cart.spec.js` |
| S0001-AC3 | Given the cart, when the visitor opens checkout, then the classic checkout form renders and an order can be placed with a test gateway | `tests/e2e/checkout.spec.js` |
| S0001-AC4 | Given a page built from theme patterns, when a content manager opens it in the editor, then sections are content-only: text, links and images are editable, layout is not | `manual: editor check per pattern, checklist in docs` |
| S0001-AC5 | Given any page at 1440, 700 and 390 px, when loaded, then there is no horizontal scroll and touch targets are at least 44 px | `tests/e2e/layout.spec.js` |
| S0001-AC6 | Given any page, when scanned with axe, then there are zero serious or critical violations | `tests/e2e/a11y.spec.js` |
| S0001-AC7 | Given the home, catalog and product pages on the seeded site, when measured by Lighthouse (mobile), then performance is at least 90 and there is no render-blocking JavaScript | `tests/e2e/performance.spec.js` (no blocking JS), `lighthouserc.json` (score) |
| S0001-AC8 | Given the theme, when `composer lint`, `composer phpstan` and `npm run lint` run, then all pass | `manual: CI runs composer lint, composer phpstan and npm run lint on every push` |
| S0001-AC9 | Given a fresh stack, when `scripts/seed-pages.sh` runs twice, then all pages exist once with lorem ipsum and demo products (idempotent) | `tests/e2e/pages.spec.js` |
| S0001-AC10 | Given colours and fonts in `theme.json`, when a token changes, then the editor and the site both reflect it | `manual: change one token and compare` |
| S0001-AC11 | Given any page, when its network requests are listed, then fonts total at most 60 KB in at most two WOFF2 files, all self-hosted, and icons come from one SVG sprite (no icon font) | `tests/e2e/assets.spec.js` |

## Design and behaviour
Direction "Pure": light background, large type, white space, subtle reveal animation (disabled with
`prefers-reduced-motion`), system font stack by default, at most one small self-hosted WOFF2 text font if the brand needs it, SVG sprite for icons, gradient placeholders until real images exist.
Prototype reference: `templates/clean-minimal/`. States to cover: empty cart, no search results, out of stock, 404.

## Data, hooks and interfaces
- Theme (presentation): templates, patterns, `theme.json`, CSS/JS assets.
- Plugin `store-kit` (logic): site-wide settings page (phone, address, socials, announcement bar), SCF field
  registration helper, demo seeding. Field groups are registered in code.
- Plugins: WooCommerce (pinned), Secure Custom Fields (pinned). Cart and checkout stay classic (plugin compatibility).

## Security and privacy
Escape all output (`esc_html`, `esc_url`, `wp_kses_post`), nonces on settings forms, capability checks on the settings
page. No personal data stored by the theme.

## Languages
English source strings with the `pure` text domain. Translations and Polylang are a later slice.

## Performance
Targets in S0001-AC7. Rules: no jQuery on non-shop pages beyond what WooCommerce loads, fonts and icons per `docs/adr/0004-fonts-and-icons.md`, images with
width/height and `loading="lazy"`, critical CSS inline, one small stylesheet per page type.

## Risks and open questions
1. **Theme slug and name.** Decided by the owner: slug `pure`, namespace `Pure\Theme`, CSS prefix `pure-`.
2. **"Pricing" page.** Decided: not needed; prices live on product cards and product pages.
3. **Wishlist and compare.** Decided: planned for a later phase, not in this spec.
4. **Fonts and icons.** Decided: system fonts by default; a small self-hosted font and an icon set are allowed under
   `docs/adr/0004-fonts-and-icons.md`.
5. **Lighthouse thresholds** are calibrated on the first run; adjust only with a recorded reason.
6. Content-only behaviour of SCF fields inside patterns is untested (ADR 0003); check in slice 3.

## Slices
1. Repository scaffold: Docker stack, scripts and CI reused from `wp-store-base`; static prototypes moved to `prototypes/`.
2. Theme skeleton: `theme.json` tokens, header, footer, base styles.
3. Home page patterns (hero, picks, highlights) in content-only mode.
4. Catalog archive and product card; category page; search results.
5. Single product page.
6. Cart and checkout styling (classic), order received.
7. Account pages.
8. Company pages as patterns: about, contacts, pricing, delivery and payment, returns, FAQ.
9. Blog index and post; legal pages and 404.
10. `store-kit` plugin: settings page and field helper; `scripts/seed-pages.sh`.
11. E2E per page, layout and axe checks; Lighthouse CI budget.

## Change log
- 2026-12-02: first draft.
- 2026-12-02: approved by the owner; pricing page dropped, wishlist/compare deferred, fonts and icons rule added (AC11).
