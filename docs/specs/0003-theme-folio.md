# Spec 0003: Theme "Folio" (editorial lifestyle), full page set

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/specs/0001-theme-pure.md`, `docs/specs/0002-theme-volt.md`, `docs/adr/0004-fonts-and-icons.md`, `docs/pages.md`; static prototype `prototypes/templates/editorial-lifestyle/`

## Context
Third direction of the catalog. Photography-led and calm: warm light palette, serif headings, generous image areas,
minimal navigation. Suits fashion, home, cosmetics, food and gifts. Shop logic, pages and quality gates are the same as
in Pure and Volt; the theme differs in presentation and in the home and header layout.

## Goal
A working WordPress theme "Folio" with every page of `docs/pages.md`, lorem ipsum content from the same seed script,
content-only patterns and the same quality gates as the other themes, in a warm editorial look with light motion.

## Non-goals
A dark mode; web fonts (system serif stack only, ADR 0004); real copy and photos; wishlist and compare; the two other
directions (separate specs); multilingual WooCommerce pages (ADR 0005).

## Scenarios
- A prospect compares Pure, Volt and Folio page by page on the same seeded content.
- A content manager edits the hero, the story block and the FAQ in content-only patterns.
- A developer starts a client project by activating Folio through `THEME_SLUG` and changing tokens in `theme.json`.

## Acceptance criteria
Same behaviour as the other themes, verified by the shared specs with `THEME_SLUG=folio`, plus the Folio-specific
criterion for motion.

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0003-AC1 | Given the seeded demo site with Folio active, when each page of `docs/pages.md` is requested, then it returns 200 and renders its own template | `tests/e2e/pages.spec.js` |
| S0003-AC2 | Given the catalog, when a visitor adds a product to the cart, then the header cart count updates without reload; checkout can place an order with a test gateway | `tests/e2e/catalog-cart.spec.js`, `tests/e2e/checkout.spec.js` |
| S0003-AC3 | Given a page built from Folio patterns, when a content manager opens it in the editor, then sections are content-only | `manual: editor check per pattern, same checklist as S0001-AC4` |
| S0003-AC4 | Given any page at 1440, 700 and 390 px, when loaded, then there is no horizontal scroll and touch targets are at least 44 px | `tests/e2e/layout.spec.js` |
| S0003-AC5 | Given any page, when scanned with axe, then there are zero serious or critical violations | `tests/e2e/a11y.spec.js` |
| S0003-AC6 | Given the home, catalog and product pages, when measured by Lighthouse (mobile), then performance is at least 90 and there is no render-blocking JavaScript | `tests/e2e/performance.spec.js`, `lighthouserc.json` |
| S0003-AC7 | Given the theme, when `composer lint`, `composer phpstan` and `npm run lint` run, then all pass | `manual: CI runs the linters on every push` |
| S0003-AC8 | Given a visitor who prefers reduced motion, when the home page loads, then no animation runs | `tests/e2e/motion.spec.js` |
| S0003-AC9 | Given any page, when its network requests are listed, then fonts total at most 60 KB in at most two WOFF2 files and icons come from one SVG sprite | `tests/e2e/assets.spec.js` |

## Design and behaviour
Direction "Folio": warm off-white background (`#faf6f1`), sand panels (`#eadfd2`), deep brown text (`#2b2623`), one
terracotta accent (`#9a5b3c` for links and buttons, with white text). System serif stack for headings and the system
sans stack for body text. Header with the logo centred and the menu and tools on the sides. Split hero (text and a large
image), large 4:5 product images, small square corners, underlined text links, outlined secondary buttons. Light motion:
a slow zoom on the hero image and a soft rise-in of the hero text, both CSS only and off with `prefers-reduced-motion`.
SVG sprite for icons, warm gradient placeholders until real images exist. States: empty cart, no search results,
out of stock, 404.

## Data, hooks and interfaces
- A new theme folder `wp-content/themes/folio`, namespace `Folio\Theme`, text domain `folio`, CSS prefix `folio-`,
  created from Pure's structure and restyled (self-contained, no shared PHP between themes).
- Plugin `store-kit` and the seed scripts are shared. No new plugins.

## Security and privacy
Same as Pure: escape all output, nonces and capability checks on settings, no personal data stored.

## Languages
English source strings, Ukrainian `.po` for the theme (carried over from Pure, new strings translated).

## Performance
Targets in S0003-AC6; same rules as the other themes.

## Risks and open questions
1. **Name.** Chosen by the assistant under the owner's standing permission to continue themes without per-step
   approval: slug `folio`, namespace `Folio\Theme`, prefix `folio-`. The owner can veto and rename before launch.
2. **Contrast of the accent.** Terracotta on the sand panels must stay at 4.5:1 or better; checked early with axe.
3. **Serif stack differs per OS**, so line breaks differ; layout tests run with a wide fallback font.
4. **Photography.** Without real images the demo shows gradients; the editorial feel depends on client photos.

## Slices
1. Scaffold from Pure, rename, warm tokens in `theme.json`.
2. Header (centred logo), footer, base typography, buttons.
3. Home patterns: split hero with light motion, picks, story/highlights.
4. Catalog, category, search, product card with 4:5 images.
5. Single product, cart, checkout, account (colours and forms).
6. Company, blog, legal and 404 pages.
7. Ukrainian translation; CI matrix includes `folio`.
8. All shared checks pass for Folio; spec set to Implemented.

## Change log
- 2026-12-03: first draft; approved by the owner's "yes" to the plan (draft the spec, then continue by slices).
