# Spec 0027: Site logo from the Customizer

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-21
- Approved: 2026-12-21 by the project owner (recommendations in the open questions accepted)
- Related: specs 0001 to 0005 (the five classic themes), spec 0010 (Frame uses the Site Logo block instead), the audit
  of 2026-12 (finding: no `custom-logo` support)

## Context
The five classic themes (Pure, Volt, Folio, Mart, Norm) print the site name as text in the header. None declares
`custom-logo` support, so the owner of a shop cannot upload a logo: Appearance > Customize > Site Identity has no
"Logo" control, and the only way to show one is to edit the theme. A logo is the first thing a client asks for after
the colours. Frame is a block theme: the Site Logo block already works there in the Site Editor, so it is not touched.
Unverified: how each header looks with a real logo (the headers were designed around a text name: Folio centres it, Norm
puts it in a blue badge, Volt is dark).

## Goal
The owner of a shop on any of the five classic themes uploads a logo in the Customizer and it replaces the text name
in the header, with the site name still available to assistive technology, without a plugin, new settings page or
third-party code.

## Non-goals
- Frame (block theme): the Site Logo block does the job.
- A second logo for dark backgrounds, an SVG sanitiser, or automatic recolouring of a logo. The owner supplies a logo
  that suits the theme (a light logo for Volt's dark header).
- Footer logo, favicon (WordPress already has the Site Icon control), the login screen logo.
- `editor-styles` (matching the editor to the theme). A separate, smaller question; it needs its own spec if wanted.

## Scenarios
- The owner opens Customize > Site Identity, picks "Select logo", crops it, publishes. Every page shows the logo in the
  header and it links to the home page.
- The owner removes the logo. The text name comes back.
- A visitor on a phone opens the shop: a wide logo shrinks to fit, the menu button and the cart stay reachable.
- A screen reader user hears the site name as the link text of the logo, once.
- A shop that has not set a logo looks exactly as it does today.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0027-AC1 | Given a classic theme, when the owner opens Customize > Site Identity, then a "Logo" control is offered | `manual: needs a signed-in administrator in the Customizer, checked once per theme at release (WordPress core adds the control when a theme declares custom-logo support; the tests assert the declared support through the rendered logo)` |
| S0027-AC2 | Given no logo is set, when a page loads, then the header shows the site name as text in a link to the home page, exactly as before | `tests/e2e/custom-logo.spec.js` |
| S0027-AC3 | Given a logo is set, when a page loads, then the header shows the image inside a link to the home page, the text name is not shown, and the link's accessible name is the site name | `tests/e2e/custom-logo.spec.js` |
| S0027-AC4 | Given a logo is set, when the page is 1280 px and 390 px wide, then the logo is at most 44 px tall, there is no horizontal scroll and the menu and cart controls stay inside the viewport | `tests/e2e/custom-logo.spec.js` |
| S0027-AC5 | Given a very wide logo (eight times as wide as tall), when the page is 390 px wide, then it shrinks to the space available instead of pushing the other header controls out | `tests/e2e/custom-logo.spec.js` |
| S0027-AC6 | Given a logo is set, when axe runs on the home page, then there are no serious or critical violations, and the logo link shows a visible focus ring and is at least 44 px tall | `tests/e2e/custom-logo.spec.js` |
| S0027-AC7 | Given a logo is set, when the page loads, then the image carries width and height attributes (no layout shift), is not lazy-loaded and adds no cookie or external request | `tests/e2e/custom-logo.spec.js` |
| S0027-AC8 | Given the logo is removed again, when a page loads, then the text name returns (the same result as AC2) | `tests/e2e/custom-logo.spec.js` |

## Design and behaviour
- `add_theme_support( 'custom-logo' )` with flexible width and height, a suggested height of 88 px (twice the display
  height, for sharp screens) and a width that the Customizer crop tool offers freely.
- Header: `has_custom_logo()` decides. With a logo, the theme prints WordPress's own `the_custom_logo()` markup inside the
  existing logo container; without one, the current text link is printed unchanged. The image's `alt` is the site name
  (WordPress's default), which becomes the link's accessible name; no second text copy is printed.
- Size: the image is capped at 40 px tall on desktop and 32 px at 390 px, its width follows its ratio, and the logo
  container may shrink (`min-width: 0`, `max-width: 100%`, `object-fit: contain`) so the existing ellipsis rule for a
  long name has an image equivalent. The 44 px target comes from the link's own height, as in the text version.
- Folio keeps the logo centred; Norm drops the blue badge background when an image is used (the badge was the text's
  frame); Mart and Volt show the image on the header colour. The theme colours are not changed.
- Focus ring and hover follow each theme's existing logo link rules.

## Data, hooks and interfaces
- Theme support flag and theme mod `custom_logo` (an attachment ID): WordPress core owns both. No option, table or
  endpoint of ours.
- Each theme's `header.php` and `functions.php` change; the CSS adds a few lines per theme. `store-kit` is not involved.
- The filter `get_custom_logo_image_attributes` keeps the image eager (it is above the fold).

## Security and privacy
The logo is a media-library image chosen by an administrator; WordPress escapes and validates the markup. Nothing is
stored or sent beyond what core already does. SVG uploads stay disabled as in core.

## Languages
No new strings: the site name is the existing blog name; the Customizer labels come from WordPress core.

## Performance
One image in the header replaces a text node. It has explicit dimensions and is not lazy-loaded, so it does not hurt
the largest paint or layout stability; checked with Lighthouse on the home page of one theme before the slice is
pushed (the result goes into the change log).

## Risks and open questions
1. Both logo and name, or the logo alone? Recommendation: the logo alone, the name kept as the image's `alt`; shops that
   want the name beside the mark can include it in the logo file.
2. Test data. The tests need a media item and the theme mod set from outside the browser. Recommendation: a small PNG in
   `tests/fixtures`, imported and set with WP-CLI through `docker compose run` in the spec's `beforeAll`, and removed in
   `afterAll`, so the demo site is left as it was; the same works in CI, which already has the compose stack.
3. Volt (dark header). Recommendation: no automatic handling; the owner uploads a light logo. Mention it in the
   theme's documentation.
4. A very tall logo uploaded without cropping. Recommendation: the CSS height cap handles it; the crop tool is the
   owner's guide.

## Slices
1. Spec approved; test fixture and WP-CLI helper; support and header on Pure; AC2 to AC8 on Pure.
2. Volt, Folio, Mart, Norm (header markup, the CSS for each layout, per-theme checks of AC3 to AC6).
3. Documentation (owner guide line), Lighthouse check, gallery refresh if the demo shows a logo, AC1 checked by hand on
   the five themes and recorded here.

## Change log
- 2026-12-21: drafted from the audit finding; waiting for the owner's approval of the open-question recommendations.
- 2026-12-21: approved with all four recommendations. Test data change: the fixture image is generated by the test
  helper (a plain PNG of the requested size) instead of a binary file in `tests/fixtures`, so the wide and tall cases
  need no extra files.
- 2026-12-21: implemented on Pure, Volt, Folio, Mart and Norm (AC2 to AC8 pass on all five). Lighthouse on Pure with a
  logo set: performance 1.0, largest paint 1.5 s, layout shift 0 in three runs. Norm's header check skips the category
  pills, which scroll sideways by design. AC1 stays a release-time manual check.
