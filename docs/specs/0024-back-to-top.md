# Spec 0024: Back-to-top button

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-16
- Approved: 2026-12-16 by the project owner (recommendations in the open questions accepted)
- Related: spec 0016 (sticky add-to-cart bar), spec 0021 (add-to-cart confirmation), spec 0010 (Frame block theme),
  ADR 0004 (no external requests)

## Context
A catalog page with filters and pagination, or a long product description with specifications and reviews, can run
many screens down. To get back to the header, the search and the menu, a visitor on a phone scrolls a long way or
learns the status-bar tap of their browser. None of the six themes offers a way back up. Skip links exist for
keyboard users at the top of the page, but nothing helps at the bottom. The feature needs no server data. Unverified:
which landmark each theme exposes for returning keyboard focus (the work of slice 1 checks it), and how the button
shares the bottom corner with the sticky bar (spec 0016) and the confirmation message (spec 0021).

## Goal
After the visitor has scrolled well past the first screen, a round button in the bottom corner returns them to the top
of the page and moves keyboard focus there too, on all six themes, without a third-party plugin and without new
settings.

## Non-goals
A progress ring, an option page, a label on the button, scroll-position memory, a separate "go to footer" button, and
any use of the button on the cart or checkout.

## Scenarios
- A visitor scrolls down a long catalog page; after about two screens a button appears at the bottom right; one tap
  returns them to the top.
- A keyboard user tabs to the button, presses Enter, and the next Tab lands on the page's first interactive control.
- On a product page with the sticky bar, the button sits above the bar and never covers the "Add to cart" button.
- With motion reduced, the page jumps to the top instead of scrolling smoothly.
- With JavaScript off, there is no button and nothing else changes.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0024-AC1 | Given a page shorter than two screens or scrolled less than that, when it is viewed, then the button is not visible and not reachable by keyboard | `tests/e2e/back-to-top.spec.js` |
| S0024-AC2 | Given the visitor scrolls down by more than two viewport heights, when scrolling stops, then the button is visible | `tests/e2e/back-to-top.spec.js` |
| S0024-AC3 | Given the button is visible, when it is activated, then the page is at the top and the button is hidden again | `tests/e2e/back-to-top.spec.js` |
| S0024-AC4 | Given the button was activated with the keyboard, when Tab is pressed next, then focus moves to the first interactive control of the page, not back to the hidden button | `tests/e2e/back-to-top.spec.js` |
| S0024-AC5 | Given reduced motion is requested, when the button is activated, then the page jumps without smooth scrolling | `tests/e2e/back-to-top.spec.js` |
| S0024-AC6 | Given the product page with the sticky bar visible, when the button is visible, then it does not overlap the bar or the sticky "Add to cart" button | `tests/e2e/back-to-top.spec.js` |
| S0024-AC7 | Given any theme, when the button is visible, then axe reports no serious or critical violations, it has an accessible name, is at least 44 px, has 3:1 contrast against the page and causes no horizontal scroll at 390 px | `tests/e2e/back-to-top.spec.js` |
| S0024-AC8 | Given the feature, when a page loads, then the script is local and deferred and adds no external request or cookie | `tests/e2e/back-to-top.spec.js` |
| S0024-AC9 | Given the Ukrainian locale, when the button is shown, then its accessible name is Ukrainian | `tests/e2e/back-to-top.spec.js` |

## Design and behaviour
- One `button type="button"` in the footer, `hidden` until the script shows it, with an `aria-label` and an icon drawn
  in CSS or inline SVG (no icon font, no image). It is `position: fixed` at the bottom right with the theme's tokens.
- The script shows it after two viewport heights of scroll and hides it again above that. It uses one passive scroll
  listener throttled with `requestAnimationFrame`: an observer sentinel placed at two screens would itself make a short
  page scrollable.
- Activation scrolls to the top (`behavior: smooth` unless reduced motion), then moves focus to the page's first
  focusable element through a temporary `tabindex="-1"` on the page wrapper, so the next Tab starts at the top.
- Next to the sticky bar the button is lifted by the bar's height; it never shares a row with the confirmation message
  (that one is centred, this one is on the right).

## Data, hooks and interfaces
- Plugin `store-kit`, class `BackToTop`, opt-in `add_theme_support( 'storekit-back-to-top' )`; script
  `assets/js/back-to-top.js`, strings passed as inline JSON. No option, route or table.
- Each theme's `main.css` carries the styles with its own tokens.

## Security and privacy
No data stored or sent. No cookie.

## Languages
English source string ("Back to top"); Ukrainian in the `store-kit` `.po`/`.mo` ("Нагору").

## Performance
About 1 KB of deferred script and no layout work while scrolling. Frame is checked with Lighthouse before its slice is
pushed (lesson of specs 0019 and 0021).

## Risks and open questions
1. Where focus goes. Recommendation: to the first focusable element at the top of the page (the skip link or the
   logo), through a temporary `tabindex="-1"` on `body`, removed on blur; decide the exact target per theme in slice 1.
2. Showing the button on cart and checkout. Recommendation: not there (non-goal): those pages are short and a fixed
   button near the totals risks covering the pay button on a phone.
3. Threshold. Recommendation: two viewport heights; a fixed pixel value breaks on tall screens.

## Slices
1. Spec approved; `BackToTop` class and script, Pure styling, AC1 to AC5 on Pure.
2. Sticky bar interaction, colours and layout on Volt, Folio, Mart, Norm (AC6, AC7); the opt-in of all five classic
   themes lands here with the first test run, so CI stays green.
3. Frame, Ukrainian string, request check (AC8, AC9), Lighthouse, gallery refresh.

## Change log
- 2026-12-16: drafted.
- 2026-12-16: approved by the owner with the three recommendations.
- 2026-12-16: implemented in three slices. Open question 1 answered: focus goes to the page body through a temporary
  `tabindex="-1"` that is removed on blur, so the next Tab lands on the page's skip link, the first control of every
  theme (`#content` on the classic themes, `#wp--skip-link--target` on Frame). The throttled scroll listener replaced
  the observer sentinel (see the approval entry). Frame needed no script variant: the button is plain markup and one
  deferred script, with no `wp-data` dependency.
