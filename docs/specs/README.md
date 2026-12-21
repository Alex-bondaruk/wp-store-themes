# Specifications (spec-driven development)

A spec is the agreed description of **what a feature must do**, written before the code and kept true afterwards.
The code and tests are checked against it; the spec is not an afterthought. Design (Figma), ADRs, specs, tests and
code form one chain:

```
decision (ADR) -> spec (docs/specs) -> tests (tests/) -> code -> check (CI) -> release
```

## Rules
1. **No feature without a spec** (a bug fix or a one-line change needs none). A spec is small: one feature slice.
2. **A human approves the spec** before implementation: goals, non-goals, prices, legal text, integrations and
   anything that touches money or personal data are not invented by an agent.
3. **Acceptance criteria are testable.** Each has an ID `S<spec>-AC<n>` (for example `S0001-AC2`), written as
   Given/When/Then, and names what verifies it.
4. **Tests carry the ID** in their name or a comment, so a criterion can be traced to a test and back.
5. **Code and spec change together**: if behaviour changes, the spec is updated in the same commit. A mismatch is a bug in one of them.
6. **Status lifecycle:** `Draft` -> `Approved` -> `Implemented` -> (`Superseded by NNNN`). Never delete a spec; supersede it.
7. `scripts/check-specs.sh` (run in CI) enforces that every criterion of an `Implemented` spec is referenced by a test
   or explicitly marked `manual: <reason>`.

## How to write one
1. Copy `TEMPLATE.md` to `docs/specs/NNNN-short-slug.md` (next free number).
2. Fill it with the `wp-architect` agent; unknowns go to "Open questions" for the owner.
3. Set `Status: Approved` only after the owner agrees.
4. Implement through the `wp-feature-flow` skill: tests first (with the criterion IDs), then code, then flip to `Implemented`.
5. Add the spec to the index below and keep its status there equal to the file's.

## Index

| Spec | Title | Status |
|---|---|---|
| [0001](0001-theme-pure.md) | Theme "Pure" (clean minimal), full page set | Implemented |
| [0002](0002-theme-volt.md) | Theme "Volt" (dark immersive), full page set | Implemented |
| [0003](0003-theme-folio.md) | Theme "Folio" (editorial lifestyle), full page set | Implemented |
| [0004](0004-theme-mart.md) | Theme "Mart" (dense marketplace), full page set | Implemented |
| [0005](0005-theme-norm.md) | Theme "Norm" (utility classic), full page set | Implemented |
| [0006](0006-demo-gallery.md) | Demo gallery of the six themes | Implemented |
| [0007](0007-contact-form.md) | Contact form | Implemented |
| [0008](0008-smtp-and-mail-testing.md) | Outgoing email through SMTP and a local mail catcher | Implemented |
| [0009](0009-comments-and-reviews.md) | Styled comments and product reviews | Implemented |
| [0010](0010-block-theme.md) | Block theme "Frame" (full site editing on WooCommerce Blocks) | Approved |
| [0011](0011-wishlist.md) | Wishlist | Implemented |
| [0012](0012-compare.md) | Product comparison | Implemented |
| [0013](0013-catalog-filters.md) | Catalog filters | Implemented |
| [0014](0014-recently-viewed.md) | Recently viewed products | Implemented |
| [0015](0015-search-suggestions.md) | Search suggestions | Implemented |
| [0016](0016-sticky-add-to-cart.md) | Sticky add-to-cart bar | Implemented |
| [0017](0017-stock-notice.md) | Stock notice | Implemented |
| [0018](0018-sale-percentage.md) | Sale percentage badge | Implemented |
| [0019](0019-free-shipping-progress.md) | Free shipping progress | Implemented |
| [0020](0020-quantity-stepper.md) | Quantity stepper | Implemented |
| [0021](0021-add-to-cart-confirmation.md) | Add-to-cart confirmation | Implemented |
| [0022](0022-empty-cart-suggestions.md) | Empty cart suggestions | Implemented |
| [0023](0023-product-image-lightbox.md) | Product image lightbox | Implemented |
| [0024](0024-back-to-top.md) | Back-to-top button | Implemented |
| [0025](0025-frame-image-lightbox.md) | Product image lightbox on Frame | Implemented |
| [0026](0026-compare-bar-items.md) | Compare bar shows the chosen products | Implemented |
| [0027](0027-custom-logo.md) | Site logo from the Customizer | Implemented |
| [0028](0028-shared-theme-css.md) | One source for the CSS shared by Pure, Volt and Folio | Implemented |
| [0029](0029-shared-theme-php-js.md) | One source for the PHP and JavaScript shared by the classic themes | Implemented |
| [0030](0030-editor-styles.md) | The block editor looks like the classic themes | Approved |
