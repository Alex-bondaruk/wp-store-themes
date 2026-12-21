# Spec 0030: The block editor looks like the classic themes

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-21
- Approved: 2026-12-21 by the project owner (recommendations in the open questions accepted)
- Related: specs 0001 to 0005 (the classic themes and their editable patterns, S0001-AC4 and its copies), spec 0028 and
  0029 (shared sources), spec 0010 (Frame already loads its stylesheet in the editor)

## Context
A content manager builds pages from the theme's patterns in the block editor (hero, picks, highlights, company and
legal pages). The five classic themes (Pure, Volt, Folio, Mart, Norm) give the editor their colours, fonts and content
widths through `theme.json`, but they do not declare editor styles: no `add_theme_support( 'editor-styles' )` and no
`add_editor_style()`. Everything the patterns rely on in the theme stylesheet (`.pure-section`, `.pure-hero`, the card
and tile classes, the button look, spacing rhythm) is missing in the editor, so a page is edited in a plainer look than
the visitor sees. Frame already calls `add_editor_style( 'assets/css/main.css' )`; it is not touched here.
Unverified at the time of writing: exactly how far the editor view differs today. Slice 1 starts by measuring it with a
test, and the measured gaps decide what the editor stylesheet must contain.

## Goal
A page opened in the block editor shows the sections, headings, buttons and cards of a theme the way the published page
does, so the content manager edits what the visitor will see, on every classic theme, without changing the front end.

## Non-goals
- Frame (block theme, already styled in the editor) and the front-end CSS.
- Pixel-perfect equality: the header, footer, cart count, search and anything that depends on WooCommerce data are not
  reproduced in the editor.
- Editing the site header or footer, template editing, or a new editing workflow.
- Styling third-party blocks beyond what the themes already style on the front end.

## Scenarios
- A content manager opens the home page. The hero shows its background, large heading and button, and the picks show
  their cards, as on the site.
- A content manager adds a Group block and a Button: the button looks like the theme's button.
- On Volt the editor canvas is dark, like the site.
- A visitor loads any page: nothing about the editor stylesheet is downloaded.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0030-AC1 | Given a post that uses the hero, picks and highlights patterns, when it is opened in the block editor, then the hero background and text colours, the heading font and size and the button colours equal the published page's | `tests/e2e/editor-styles.spec.js` |
| S0030-AC2 | Given the same post, when it is opened at 1280 px, then the section padding and the content and wide widths equal the published page's within 1 px | `tests/e2e/editor-styles.spec.js` |
| S0030-AC3 | Given the editor canvas of each classic theme, when it loads, then it shows the theme's page background and text colour (dark on Volt) | `tests/e2e/editor-styles.spec.js` |
| S0030-AC4 | Given a public page, when it loads, then no editor stylesheet is requested | `tests/e2e/editor-styles.spec.js` |
| S0030-AC5 | Given the editor stylesheet of a theme, when its size is measured, then it is at most 30 KB and holds no rule for the site header, footer, cart, search panel or other chrome that the editor does not show | `tests/build-theme-files.test.js` |
| S0030-AC6 | Given a theme, when the owner opens the editor on a post, then the pattern blocks show no "unexpected or invalid content" warning (the editor styles do not change block markup) | `tests/e2e/editor-styles.spec.js` |

## Design and behaviour
- Each classic theme declares `add_theme_support( 'editor-styles' )` and calls `add_editor_style( 'assets/css/editor.css' )`
  in its `after_setup_theme` callback (a shared line in the generated `functions.php`, spec 0029).
- `editor.css` is a dedicated stylesheet, not a copy of `main.css`: it holds the rules for content the editor shows
  (container and section rhythm, hero, cards, tiles, buttons, headings, lists, quotes, tables), written against the
  same class names the patterns use. WordPress scopes the file to the editor canvas automatically. Colours, fonts and
  widths keep coming from `theme.json`, so there is one source for each token.
- For Pure, Volt and Folio the file is generated from `src/classic-css/` like the other stylesheets (a shared
  `editor.css` with `{{p}}`, plus each theme's own file); Mart and Norm keep a hand-written file, as their CSS is not
  generated. The generator needs no new feature.
- The stylesheet is loaded by the editor only: `add_editor_style()` does not enqueue anything on the front end.
- Whether the editor canvas runs in an iframe depends on the block versions in use; the test reads computed styles
  inside whichever canvas is present.

## Data, hooks and interfaces
Theme support flag and `add_editor_style()` (WordPress core). New files: `assets/css/editor.css` in each classic theme,
sources under `src/classic-css/` for three of them, `tests/e2e/editor-styles.spec.js`, a small helper that creates and
removes a temporary administrator through WP-CLI so the test can sign in (same pattern as the logo helper in spec 0027).
No option, table or endpoint.

## Security and privacy
The test administrator exists only for the test run, has a random password that is never printed or stored, and is
deleted afterwards. Nothing new is stored or sent by the themes.

## Languages
No strings.

## Performance
No front-end effect (AC4). The editor loads one extra stylesheet of at most 30 KB.

## Risks and open questions
1. Dedicated `editor.css` or reuse of the whole `main.css` as Frame does. Recommendation: dedicated; the full file
   carries header, cart and checkout rules that need other markup and can bleed into the canvas.
2. Where the rules come from. Recommendation: copy the content rules out of `main.css` into `editor.css` rather than
   splitting `main.css` in two, so the front end is not touched; the duplication is small and the AC1 and AC2
   comparisons keep the two from drifting apart.
3. Frame. Recommendation: leave it as is (it already styles the editor); if its editor view proves poor, a separate spec.
4. Test sign-in. Recommendation: a temporary administrator created by WP-CLI with a random password, removed in
   `afterAll`; no stored credentials and no change to the demo users.
5. Unverified: the size of the gap today. Mitigation: slice 1 writes the test first and records which probes fail on
   Pure before the stylesheet exists.

## Slices
1. Spec approved; sign-in helper and `editor-styles.spec.js` measured on Pure (failing before); Pure `editor.css`,
   support line, AC1 to AC4 on Pure.
2. Volt and Folio (editor files generated from the shared sources).
3. Mart and Norm (hand-written files).
4. Size and chrome check (AC5), documentation (README line), manual AC6 on the five themes, spec Implemented.

## Change log
- 2026-12-21: drafted; waiting for the owner's approval of the open-question recommendations.
- 2026-12-21: approved with all five recommendations.
- 2026-12-21: slices 1 and 2 done together. Measured on Pure before the stylesheet existed: the hero background, heading
  font and colours and the page colours already matched (they come from `theme.json`); the button (grey instead of the
  theme accent) and the section padding (0 instead of 96 px) did not. The test compares the seeded front page, because
  the home patterns are meant for `front-page.php` (no container); a page that uses `page.php` sits inside a 1200 px
  container with padding, which the editor canvas cannot know. With `editor.css` AC1 to AC4 pass on Pure, Volt and Folio
  (shared source, Folio hero override); without it AC1 and AC2 fail. The front-end HTML of 22 pages is unchanged on all
  five themes. Mart and Norm have a placeholder `editor.css` (slice 3).
- 2026-12-21: slices 3 and 4 done. Pushing slice 1 and 2 left CI red: the editor test failed on Mart and Norm, whose
  `editor.css` was still a placeholder (my mistake: the test should have passed on every theme, or skipped the unfinished
  ones, before the push). Mart and Norm now have their content rules copied by hand from `main.css` (the files carry a
  note to keep them in step). The hero probes are theme-neutral (Norm has no button or h1 in its hero). AC6 is now an
  automatic check (no `.block-editor-warning` in the canvas) instead of a manual one; AC5 is a test over the five
  files (size and no chrome selectors). AC1 to AC4 and AC6 pass on all five themes. Spec implemented.
