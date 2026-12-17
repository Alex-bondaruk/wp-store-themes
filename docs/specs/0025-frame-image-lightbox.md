# Spec 0025: Product image lightbox on Frame

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-16
- Approved: 2026-12-16 by the project owner (recommendations in the open questions accepted)
- Related: spec 0023 (lightbox on the classic themes), spec 0010 (Frame block theme), ADR 0004 (no external requests)

## Context
Spec 0023 gave the five classic themes WooCommerce's PhotoSwipe lightbox. Frame was excluded: it removes the
gallery slider, zoom and PhotoSwipe scripts on purpose (`plain_product_gallery` in its `functions.php`), because they
swap the first image after load and delay the largest paint, and its Lighthouse budget depends on that. A Frame
visitor therefore cannot enlarge the product image. Unverified: whether the plain gallery still renders a link
around the main image (the link's `href` is the large file), and how a native dialog scores on axe; slice 1 checks
both.

## Goal
On Frame's product page, activating the main image opens it large in a dialog, closable with a button, Escape or a
tap outside, with keyboard focus kept inside and returned afterwards, without adding any cost to the first paint and
without loading PhotoSwipe.

## Non-goals
PhotoSwipe or any third-party library, hover zoom, swiping between several images (the plain gallery shows the main
image and a thumbnail strip; stepping through thumbnails is a separate feature), video, changing the gallery layout,
lightbox on the catalog cards, any change to the classic themes.

## Scenarios
- A visitor clicks the product image; it opens large over a dark backdrop with a close button.
- The visitor presses Escape; the dialog closes and focus is back on the image link.
- A visitor without JavaScript clicks the image and the browser opens the large file, as before.
- A product without images shows the placeholder and no trigger.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0025-AC1 | Given a Frame product with an image, when the main image is clicked, then a dialog with the large image opens | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC2 | Given the dialog is open, when Escape is pressed or the close button is used, then it closes and focus returns to the image link | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC3 | Given the dialog is open, when Tab is pressed repeatedly, then focus stays inside the dialog | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC4 | Given the dialog is open, when the backdrop is clicked, then it closes | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC5 | Given a product without images, when the page loads, then there is no trigger and no error | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC6 | Given the open dialog, when scanned with axe, then there are no serious or critical violations, and the close control is at least 44 px | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC7 | Given a viewport of 390 px, when the dialog is open, then the page has no horizontal scroll and the image fits the screen | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC8 | Given reduced motion is requested, when the dialog opens or closes, then it does not animate | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC9 | Given the feature, when the product page loads and the dialog opens, then every script is local and there is no external request or cookie | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC10 | Given the Ukrainian locale, when the dialog opens, then the close control label is Ukrainian | `tests/e2e/frame-lightbox.spec.js` |
| S0025-AC11 | Given Frame's product page, when Lighthouse runs, then the existing performance budgets still pass and the script loads only on product pages | `tests/e2e/frame-lightbox.spec.js`, `lighthouserc.json` |

## Design and behaviour
- A small plugin script `assets/js/image-lightbox.js` enhances the existing image link: on click it prevents the
  navigation and opens a native `<dialog>` holding the large image (taken from the link's `href`). The dialog element
  is created on the first click, so the page load pays only for the small script. No click handler means the link
  keeps working as a plain link (no-JS fallback).
- `showModal()` gives the focus trap, Escape and the backdrop for free; the script adds the close button, closes on a
  backdrop click and restores focus to the image link.
- The script is `defer` and enqueued only on single product pages and only for themes that opt in.
- Reduced motion: no transition on the dialog at all (simplest and always safe).

## Data, hooks and interfaces
- New plugin class `StoreKit\ImageLightbox` (`includes/class-imagelightbox.php`), enabled by
  `add_theme_support( 'storekit-image-lightbox' )` in Frame's `functions.php` only (the classic themes keep
  WooCommerce's PhotoSwipe).
- CSS block "Image lightbox (spec 0025)" in Frame's stylesheet (dialog size, backdrop, close button).
- Unit test `tests/Unit/ImageLightboxTest.php` for the enqueue conditions.

## Security and privacy
No data stored or sent. The image URL comes from the page's own link; the script sets it with `setAttribute` on an
`img` element and never writes HTML from the link.

## Languages
One new string, "Close" (aria-label of the close button), added to `store-kit-uk.po` as "Закрити".

## Performance
The script is a few hundred bytes, deferred, product pages only, and creates the dialog lazily, so it cannot delay the
largest paint. The large image is fetched only on the first open. Measured with Lighthouse on Frame before the slice
is pushed (AC11).

## Risks and open questions
1. Link around the image. If Frame's plain gallery has no link around the main image, the script must wrap or read
   `data-large_image` instead. Recommendation: decide in slice 1 after reading the rendered markup; prefer reading the
   link and fall back to the image's `data-large_image`.
2. Several images. Recommendation: out of scope; the dialog shows only the clicked image.
3. Native `<dialog>` versus a custom overlay. Recommendation: native `<dialog>` (focus trap, Escape and top layer for
   free; supported by every browser in the target list).

## Slices
1. Spec approved; `ImageLightbox` class, script, opt-in and CSS on Frame; AC1 to AC5 and the unit test.
2. Accessibility and layout: axe, 44 px target, 390 px, reduced motion (AC6 to AC8).
3. Ukrainian label, request check and Lighthouse (AC9 to AC11).

## Change log
- 2026-12-16: drafted.
- 2026-12-16: approved by the owner with the three recommendations.
- 2026-12-16: slice 1 showed a native modal dialog lets Tab leave the page, so the script keeps focus on the close
  button. Slice 2 needed no CSS change. Implemented in three slices; AC1 to AC11 hold on Frame, and the lightbox
  script loads on single product pages only.
