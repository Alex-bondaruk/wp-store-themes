# Spec 0002: Theme "Volt" (dark immersive), full page set

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/specs/0001-theme-pure.md`, `docs/adr/0004-fonts-and-icons.md`, `docs/pages.md`; static prototype `prototypes/templates/dark-immersive/`

## Context
Second direction of the catalog after "Pure". The owner chose the bold, high-contrast direction (2026-12-03). It suits
electronics, gaming and technical goods. The shop logic, pages, content model and quality gates are the same as in
Pure; the theme differs in presentation.

## Goal
A working WordPress theme "Volt" with every page of `docs/pages.md`, default lorem ipsum content from the same seed
script, content-only patterns, and the same quality gates as Pure, on a dark colour scheme with one lime accent and
an animated hero.

## Non-goals
A light/dark switch (Volt is dark only); real copy and photos; wishlist and compare; the other three directions
(separate specs); a rewrite of shared plugin logic; multilingual WooCommerce pages (ADR 0005).

## Scenarios
- A prospect compares Pure and Volt page by page on the same seeded content.
- A content manager edits the hero and FAQ in content-only patterns, exactly as in Pure.
- A developer starts a client project: activates Volt through `THEME_SLUG`, changes tokens in `theme.json`.

## Acceptance criteria
Same behaviour as Pure, verified by the same specs against the Volt theme (`THEME_SLUG=volt`), plus the Volt-specific
criteria below.

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0002-AC1 | Given the seeded demo site with Volt active, when each page of `docs/pages.md` is requested, then it returns 200 and renders its own template | `tests/e2e/pages.spec.js` |
| S0002-AC2 | Given the catalog, when a visitor adds a product to the cart, then the header cart count updates without reload; checkout can place an order with a test gateway | `tests/e2e/catalog-cart.spec.js`, `tests/e2e/checkout.spec.js` |
| S0002-AC3 | Given a page built from Volt patterns, when a content manager opens it in the editor, then sections are content-only | `manual: editor check per pattern, same checklist as S0001-AC4` |
| S0002-AC4 | Given any page at 1440, 700 and 390 px, when loaded, then there is no horizontal scroll and touch targets are at least 44 px | `tests/e2e/layout.spec.js` |
| S0002-AC5 | Given any page, when scanned with axe, then there are zero serious or critical violations, including text contrast on the dark background and on the accent | `tests/e2e/a11y.spec.js` |
| S0002-AC6 | Given the home, catalog and product pages, when measured by Lighthouse (mobile), then performance is at least 90 and there is no render-blocking JavaScript | `tests/e2e/performance.spec.js`, `lighthouserc.json` |
| S0002-AC7 | Given the theme, when `composer lint`, `composer phpstan` and `npm run lint` run, then all pass | `manual: CI runs the linters on every push` |
| S0002-AC8 | Given a visitor who prefers reduced motion, when the home page loads, then no animation runs | `tests/e2e/motion.spec.js` |
| S0002-AC9 | Given any page, when its network requests are listed, then fonts total at most 60 KB in at most two WOFF2 files and icons come from one SVG sprite | `tests/e2e/assets.spec.js` |

## Design and behaviour
Direction "Volt": near-black background (`#0a0b0f`), panel surfaces, light text, one lime accent (`#b6ff3c`, dark text on
accent buttons), large display headings, product cards as raised panels, an animated hero (CSS only, disabled with
`prefers-reduced-motion`). System fonts by default (ADR 0004), SVG sprite for icons, gradient placeholders until real
images exist. States: empty cart, no search results, out of stock, 404.

## Data, hooks and interfaces
- A new theme folder `wp-content/themes/volt`, namespace `Volt\Theme`, text domain `volt`, CSS prefix `volt-`.
  Created as a copy of Pure's structure (templates, patterns, inc) and restyled; no shared PHP between themes, so each
  theme stays a self-contained starting point for a client project.
- Plugin `store-kit` and the seed scripts are shared; `seed-pages.sh` already takes the theme slug.
- No new plugins.

## Security and privacy
Same as Pure: escape all output, nonces and capability checks on settings, no personal data stored.

## Languages
English source strings, Ukrainian `.po` for the theme (Pure's approach).

## Performance
Targets in S0002-AC6; same rules as Pure (footer scripts, one small stylesheet per page type).

## Risks and open questions
1. **Name.** Proposed slug `volt`, namespace `Volt\Theme`, prefix `volt-`. Owner to confirm.
2. **Dark theme accessibility.** Contrast of muted text and of the accent on panels must be checked early (axe).
3. **Duplication.** A full copy of Pure's templates doubles maintenance of shared fixes. Accepted for self-contained
   client starting points; revisit if the fifth theme makes it painful.
4. **WooCommerce plugin CSS and dark mode.** WooCommerce notices, forms and payment boxes assume a light background;
   each needs an explicit dark style.

## Slices
1. Scaffold: copy Pure's structure, rename (namespace, prefix, text domain), `theme.json` dark tokens.
2. Header, footer, base styles, animated hero and reduced-motion handling.
3. Home patterns.
4. Catalog, category, search, product card.
5. Single product.
6. Cart, checkout, order received.
7. Account.
8. Company patterns.
9. Blog, legal, 404.
10. Ukrainian translation; seed and CI run with `THEME_SLUG=volt`.
11. Layout, axe and Lighthouse checks pass for Volt; spec set to Implemented.

## Change log
- 2026-12-03: first draft after the owner chose the bold direction.
- 2026-12-03: approved by the owner, name `volt` confirmed.
