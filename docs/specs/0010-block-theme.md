# Spec 0010: Block theme "Frame" (full site editing on WooCommerce Blocks)

- Status: Approved
- Owner (approver): project owner
- Date: 2026-12-08
- Approved: 2026-12-08 by the project owner (name "Frame" and test rework confirmed)
- Related: `docs/specs/0001-theme-pure.md` (shared theme rules), ADR 0001 (content editing model), ADR 0004 (system fonts)

## Context
The catalog has five classic themes (PHP templates). Prospective clients ask about block themes and full site editing,
and the market offers many free ones for WooCommerce. We have no block theme to show, so we cannot answer "why classic".
A sixth entry built the block way gives an honest side-by-side comparison.

## Goal
One block theme "Frame" with the same page set as `docs/pages.md`, built from theme.json, block templates, template
parts, patterns and WooCommerce Blocks (cart and checkout blocks, product collection), passing the same quality gates
as the classic themes, plus a written comparison "classic vs block" for client conversations.

## Non-goals
A headless storefront (separate decision, needs a hosting ADR), a page builder, paid block themes or plugins, a new
visual direction (Frame reuses the "Pure" tokens so the comparison is about technology, not looks), Polylang
translations of block templates (a later slice, see ADR 0005).

## Scenarios
- A prospect opens the demo gallery and sees six entries; Frame looks like Pure but is edited in the Site Editor.
- A content manager changes the header, footer and a page layout in the Site Editor without a developer.
- A developer compares the maintenance cost of the two approaches using the comparison document.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0010-AC1 | Given the seeded demo site with Frame active, when each page of `docs/pages.md` is requested, then it returns 200 and renders its own template | `tests/e2e/pages.spec.js` |
| S0010-AC2 | Given the catalog, when a visitor adds a product to the cart, then the cart block lists it and the checkout block renders | `tests/e2e/catalog-cart.spec.js` |
| S0010-AC3 | Given any page at 1440, 700 and 390 px, when loaded, then there is no horizontal scroll and touch targets are at least 44 px | `tests/e2e/layout.spec.js` |
| S0010-AC4 | Given any page, when scanned with axe, then there are zero serious or critical violations | `tests/e2e/a11y.spec.js` |
| S0010-AC5 | Given the home, catalog and product pages, when measured by Lighthouse (mobile), then performance is at least 90 | `lighthouserc.json` |
| S0010-AC6 | Given the Site Editor, when a manager edits header, footer and home layout, then changes save and show on the site | `manual: editor check, checklist in docs/comparison-classic-vs-block.md` |
| S0010-AC7 | Given the repository, when the comparison document is read, then it states build effort, editing freedom, performance and plugin compatibility with measured numbers | `manual: document review by the owner` |
| S0010-AC8 | Given CI, when it runs, then Frame is part of the theme matrix and all jobs pass | `manual: CI matrix lists the theme` |

## Design and behaviour
`theme.json` carries the "Pure" tokens. Templates are HTML block templates (`templates/`, `parts/`); home, FAQ and
company pages are patterns. Cart and checkout use WooCommerce Blocks; the catalog uses the product collection block.
Icons stay an SVG sprite (ADR 0004 spirit: no external requests).

## Data, hooks and interfaces
Theme only. Seed scripts get `THEME_SLUG=frame` support; no new custom fields.

## Security and privacy
No new personal data. Cart and checkout blocks are WooCommerce code; payment handling is unchanged.

## Languages
Block templates and patterns are English source text; Ukrainian goes into `.po`/`.mo` for pattern strings. Translating
the template markup itself is out of scope (Non-goals).

## Performance
Block themes load per-block CSS only for used blocks; this is measured, not assumed (S0010-AC5, AC7).

## Risks and open questions
1. Existing E2E tests rely on classic selectors; the cart and checkout blocks have different markup. Resolved: a
   theme-aware layer in `tests/e2e/theme.js` (selectors per theme type), approved by the owner.
2. Content-only editing (ADR 0001) works differently in the Site Editor; parity is unproven (checked in S0010-AC6).
3. Name "Frame": confirmed by the owner.
4. WooCommerce Blocks print a hidden mini-cart drawer with focusable content and a product button label that does not
   contain its visible text; both fail axe out of the box and are fixed with two small render filters in `functions.php`.
   They go into the comparison document (slice 4) as maintenance cost of the block approach.

## Slices
1. Done: spec approved; skeleton theme, `theme.json`, header/footer parts, home template, seed support.
2. Done: catalog, product, cart and checkout templates with WooCommerce Blocks; test adaptation.
3. Done: remaining pages as patterns, blog and comments with core blocks, Ukrainian strings, gallery entry, CI matrix.
4. Done: comparison document with measured numbers (`docs/comparison-classic-vs-block.md`). The spec becomes Implemented
   once the owner confirms a green CI run with the `frame` jobs (S0010-AC8) and the Site Editor checklist (S0010-AC6).
