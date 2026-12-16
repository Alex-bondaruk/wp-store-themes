# Spec 0023: Product image lightbox

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-15
- Approved: 2026-12-15 by the project owner (recommendations in the open questions accepted)
- Related: spec 0010 (Frame block theme), spec 0016 (sticky add-to-cart), ADR 0004 (no external requests)

## Context
On the product page the main image is a fixed-size picture; a visitor who wants to see detail (a port layout, a
label, a texture) cannot enlarge it. WooCommerce ships a lightbox (PhotoSwipe) and a hover zoom for the classic
gallery, both off unless the theme declares `wc-product-gallery-lightbox` and `wc-product-gallery-zoom`. All five
classic themes declare only `wc-product-gallery-slider`. Frame's product page renders the classic gallery too
(spec 0010 notes it still uses the classic form). Unverified: how PhotoSwipe's own markup and focus handling score
on axe and keyboard use (slice 1 measures it), and the demo products have no images today, so the seed must create
some before any test can run.

## Goal
On a product page, activating the main image opens it large in WooCommerce's lightbox, closable with a button, Escape
or a tap outside, with keyboard focus kept inside and returned afterwards, on the five classic themes, using only
WooCommerce's own bundled script and no third-party plugin. Frame is excluded by design (see the change log).

## Non-goals
A custom lightbox script, hover zoom (it does nothing on touch and fights the lightbox on desktop), video, 360 views,
lightbox on the catalog cards, changing the gallery layout or the thumbnail strip.

## Scenarios
- A visitor clicks the product image; it opens large over a dark backdrop with a close button.
- The visitor presses Escape; the lightbox closes and focus is back on the image link.
- On a product with several images the visitor steps through them with the arrow keys or the on-screen arrows.
- A product without images shows WooCommerce's placeholder and no lightbox trigger.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0023-AC1 | Given a product with an image, when the main image is clicked, then a dialog with the large image opens | `tests/e2e/lightbox.spec.js` |
| S0023-AC2 | Given the lightbox is open, when Escape is pressed or the close button is used, then it closes and focus returns to the image link | `tests/e2e/lightbox.spec.js` |
| S0023-AC3 | Given the lightbox is open, when Tab is pressed repeatedly, then focus stays inside the dialog | `tests/e2e/lightbox.spec.js` |
| S0023-AC4 | Given a product with several images, when the next control or the right arrow key is used, then the next image shows | `tests/e2e/lightbox.spec.js` |
| S0023-AC5 | Given a product without images, when the page loads, then there is no image link to open and no error | `tests/e2e/lightbox.spec.js` |
| S0023-AC6 | Given the open lightbox on any theme, when scanned with axe, then there are no serious or critical violations, and the close and arrow controls are at least 44 px | `tests/e2e/lightbox.spec.js` |
| S0023-AC7 | Given a viewport of 390 px, when the lightbox is open, then the page has no horizontal scroll and the image fits the screen | `tests/e2e/lightbox.spec.js` |
| S0023-AC8 | Given reduced motion is requested, when the lightbox opens or closes, then it does not animate | `tests/e2e/lightbox.spec.js` |
| S0023-AC9 | Given the feature, when the product page loads and the lightbox opens, then every script is local and there is no external request or cookie | `tests/e2e/lightbox.spec.js` |
| S0023-AC10 | Given the Ukrainian locale, when the lightbox opens, then its control labels are Ukrainian | `tests/e2e/lightbox.spec.js` |

## Design and behaviour
- No new script: the themes declare `wc-product-gallery-lightbox` and WooCommerce loads its bundled PhotoSwipe only
  on product pages. Hover zoom stays off. The image link itself opens the lightbox (no magnifier icon is rendered in
  this setup), so its click target is the whole image.
- No theme CSS was needed: slice 2 measured the PhotoSwipe controls (44 px or larger), axe, 390 px and reduced motion
  on all five classic themes and every check passed with WooCommerce's own styles.
- Gallery images need a large source: the seed generates 1600 px images so the lightbox has more to show than the
  displayed size.

## Data, hooks and interfaces
- Theme `functions.php` of all six themes: `add_theme_support( 'wc-product-gallery-lightbox' )`. No plugin class is
  needed unless slice 1 shows a gap PhotoSwipe cannot cover (see open question 1).
- `scripts/seed-demo.php`: one extra demo product, "Sample gallery laptop" (`demo-lightbox`), hidden from the catalog,
  with two generated images. It stays out of the shop, search and filters so their counts do not change; the plain
  demo products keep no image and cover the placeholder case (AC5).

## Security and privacy
No data stored or sent. PhotoSwipe is WooCommerce's own bundled copy; nothing is fetched from a CDN.

## Languages
PhotoSwipe's labels (Close, Next, Previous, Zoom) come from WooCommerce's translations. If the Ukrainian ones are
missing or wrong, a filter on `woocommerce_single_product_photoswipe_options` supplies them from the theme (slice 3).

## Performance
WooCommerce loads PhotoSwipe on product pages only; the cost is measured with Lighthouse on Frame before the slice
is pushed (lesson of specs 0019 and 0021). Large demo images must not break the existing image budgets.

## Risks and open questions
1. PhotoSwipe focus handling and axe results. Recommendation: accept WooCommerce's behaviour if AC2, AC3 and AC6 pass;
   only if they fail add a small theme-side fix, and decide in slice 1.
2. Frame product page. Recommendation: confirm in slice 3 that its classic gallery picks up the support; if the block
   gallery is used, report and defer rather than replace it.
3. Hover zoom. Recommendation: keep it off on every theme (touch devices get nothing, desktop gets two competing
   zooms).

## Slices
1. Spec approved; demo images in the seed, support declared on Pure, theme CSS, AC1 to AC5 on Pure.
2. Measure the remaining four classic themes: 44 px targets, axe, 390 px, reduced motion (AC6 to AC8); the support is
   declared on all five in slice 1 so CI stays green, and no CSS turned out to be necessary.
3. Ukrainian labels and request check (AC9, AC10); Frame turned out to be excluded by design (see the change log).

## Change log
- 2026-12-15: drafted.
- 2026-12-15: approved by the owner with the three recommendations.
- 2026-12-15: slice 2 measured WooCommerce's own styles and found no need for theme CSS. The planned trigger icon does
  not exist in the rendered gallery (the image link opens the lightbox), so the design section and AC5 were corrected.
- 2026-12-16: slice 3 found that Frame removes the gallery scripts on purpose (`plain_product_gallery` in its
  `functions.php`, spec 0010): the slider, zoom and PhotoSwipe scripts swap the first image after load and delay the
  largest paint, and Frame's Lighthouse budget depends on that. Following the approved recommendation of open
  question 2, Frame keeps its plain gallery and has no lightbox; its tests skip with that reason. A lightbox for Frame
  would need a separate design (a lazy PhotoSwipe that loads on the first click) and its own spec. Open question 3
  stands: hover zoom is off everywhere. The Ukrainian labels (AC10) come from WooCommerce's own translation, so no
  filter was added.
- 2026-12-16: implemented on the five classic themes in three slices; AC1 to AC10 hold on all five.
