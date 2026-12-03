# Spec 0006: Demo gallery of the five themes

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/plan.md` (preview site), `docs/specs/0001..0005`

## Context
Prospective clients should see the five themes without installing anything. A live WordPress preview needs hosting, which
is still an owner decision. The owner chose a static gallery first ("Static gallery on GitHub Pages") and a live site later.

## Goal
One public web page where a visitor switches between the five themes and between desktop and mobile and sees real
screenshots of every key page. It needs no server and costs nothing.

## Non-goals
A live store (planned later, after the hosting decision); video; editing content; analytics.

## Scenarios
- A prospect opens the link, picks a theme and scrolls through home, catalog, product, cart, checkout and contacts.
- The owner re-captures the screenshots after a theme change with one command and commits them.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0006-AC1 | Given a running local site, when `scripts/capture-gallery.sh` runs, then every theme has desktop and mobile screenshots of the six key pages | `manual: run the script and count the files` |
| S0006-AC2 | Given the gallery page, when a visitor chooses a theme and a device, then only that theme's screenshots of that device are shown | `tests/e2e/gallery.spec.js` |
| S0006-AC3 | Given the gallery page at 1440, 700 and 390 px, when loaded, then there is no horizontal scroll and axe finds no serious or critical violation | `tests/e2e/gallery.spec.js` |
| S0006-AC4 | Given a push to `main`, when CI runs, then the gallery is published to GitHub Pages | `manual: the Pages workflow run is green and the URL opens` |

## Design and behaviour
A single static `gallery/index.html` with a theme switcher (five buttons with a short description of each direction),
a desktop/mobile toggle and a vertical list of screenshots with captions. System fonts, no framework, images lazy-loaded
as WebP. Captions and descriptions are English (the audience is the owner's clients; the page can be translated later).

## Data, hooks and interfaces
- `scripts/capture-gallery.sh` switches each theme, reseeds pages, and runs `scripts/capture-gallery.js` (Playwright).
- Output in `gallery/img/<theme>/<page>-<device>.webp`, committed to the repository.
- `.github/workflows/pages.yml` publishes the `gallery/` folder with the GitHub Pages actions.
- One manual step for the owner: Settings > Pages > Source: GitHub Actions.

## Security and privacy
Screenshots show lorem ipsum and demo products only; no personal data, no admin screens.

## Performance
Images are WebP, lazy-loaded, with width and height set; the page has no JavaScript dependency beyond the switcher.

## Risks and open questions
1. **Screenshots are not interactive.** A client cannot try the cart; the live preview closes that gap later.
2. **Repository size.** About 60 WebP files; re-captures add to history, so capture only after real theme changes.

## Slices
1. Capture script and the first set of screenshots.
2. The gallery page and its tests.
3. Pages workflow and README link.

## Change log
- 2026-12-03: first draft; approved by the owner's choice of a static gallery.
- 2026-12-03: implemented; the Pages workflow is added, enabling Pages in the repository settings is the owner's step.
