# Spec 0029: One source for the PHP and JavaScript that the classic themes share

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-21
- Approved: 2026-12-21 by the project owner (recommendations in the open questions accepted)
- Related: spec 0028 (same idea for CSS, and the generator this spec extends), specs 0001 to 0005 (the classic themes)

## Context
Spec 0028 removed the copied CSS of Pure, Volt and Folio. The PHP and JavaScript of the five classic themes (Pure, Volt,
Folio, Mart, Norm) have the same problem. Measured on 2026-12-21, after the theme name is normalised (slug, capitalised
name, namespace, text domain and `$pure_` style variables):

- 17 of the 27 template, template-part and pattern files are identical in all five themes: `404.php`, `archive.php`,
  `comments.php`, `footer.php`, `front-page.php`, `home.php`, `index.php`, `page.php`, `search.php`, `single.php`,
  `template-parts/*`, the company and legal patterns, `home-picks.php`, and `assets/js/navigation.js`.
- `functions.php` differs by 4 lines (Pure, Volt, Folio) or 6 lines (Mart, Norm); `inc/woocommerce.php` by 10 lines
  (Volt adds a placeholder filter) or 42 to 59 lines (Mart, Norm); `header.php` by 10 lines (Volt, Folio) or 64 to 79
  lines (Mart, Norm); `searchform.php` by 16 to 18 lines; `home-hero.php` and `home-highlights.php` hold each
  theme's own design.
- Roughly 1,300 lines are therefore kept five times. A fix to the comments template, the search form or the mobile menu
  script has to be made five times, and an earlier change already left a harmless inconsistency between themes (the
  logo filter is written with different escaping in two of them).

## Goal
A PHP or JavaScript file that the classic themes share is written once. Each theme still ships ordinary files, with no
build step on the host, and every rendered page stays the same.

## Non-goals
- Frame (block theme: its own patterns and templates) and `store-kit` (already shared).
- Any change to what a page contains or how it behaves. This is a refactor.
- Moving theme code into the plugin (themes must stay installable on their own).
- Merging the five themes' CSS beyond what spec 0028 did.
- `style.css` (the theme header differs by design), `theme.json`, `languages/`, images.

## Scenarios
- A maintainer fixes the comments template once, runs one command, and five themes get the fix.
- A maintainer changes only Mart's header: the change goes into Mart's own file and the other themes do not move.
- Someone edits a generated template by hand: the check fails in the commit hook and in CI and names the source to edit.
- The translation tools still find every string, in each theme's own files.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0029-AC1 | Given shared PHP and JavaScript sources, when the build runs, then each listed theme gets every file, the placeholders for the slug, the capitalised name and the namespace are replaced, no other theme's name appears, and a second run changes nothing | `tests/build-theme-files.test.js` |
| S0029-AC2 | Given a theme file with the same path as a shared file, when the build runs, then that theme gets its own file instead of the shared one and the other themes are unaffected | `tests/build-theme-files.test.js` |
| S0029-AC3 | Given a slot marker written as a PHP or JavaScript comment in a shared file, when a theme has a slot file, then its code appears at the marker, otherwise nothing does | `tests/build-theme-files.test.js` |
| S0029-AC4 | Given a generated PHP or JavaScript file edited by hand, when the check runs, then it fails and names the file | `tests/build-theme-files.test.js` |
| S0029-AC5 | Given a generated PHP file, when it is opened, then it still starts with the opening tag and the file docblock, and that docblock says the file is generated and names its sources; a JavaScript file says the same in its header comment | `tests/build-theme-files.test.js` |
| S0029-AC6 | Given the migration, when the rendered HTML of the key pages is compared before and after for each theme (ids and nonces ignored), then it is identical | `manual: one-off snapshot comparison at each migration step, result recorded in the change log` |
| S0029-AC7 | Given the migrated themes, when the whole E2E suite runs on each of the five themes and PHP lint, PHPStan, ESLint and the translation extraction run, then they pass as before | `manual: the existing suites are the evidence, run per theme at each step and again in CI` |

## Design and behaviour
- The generator of spec 0028 (`scripts/build-theme-css.js`) becomes `scripts/build-theme-files.js` and handles two kinds
  of source tree: CSS as before, and a new `src/classic/` tree that mirrors the theme folder:
  `src/classic/shared/<path>` for a file all listed themes share and `src/classic/<theme>/<path>` for a theme's own
  version of the same path or its own extra file.
- Placeholders in shared sources: `{{p}}` the slug (`pure`; class prefix, text domain, variable prefix, file names in
  strings), `{{P}}` the capitalised name (`Pure`; namespace `{{P}}\Theme`, `@package {{P}}`).
- A theme file with the same path as a shared file replaces it whole. For small differences a shared file carries a slot
  marker (`/* {{slot:name}} */`, valid in PHP and JavaScript) filled from `<theme>/<path>.<name>` (the slot
  file keeps the real extension, for example `functions.theme-setup.php`), as in spec 0028.
- Each shared PHP or JavaScript source carries the line `{{generated}}` inside its first docblock or comment; the
  generator replaces it with `Generated by scripts/build-theme-files.js from <sources>. Do not edit; edit the sources.`
  and fails when a shared source has no such line. The file therefore stays valid for `phpcs` and WordPress.
- `npm run build:themes` and `npm run check:themes` replace `build:css` and `check:css`; the hook and CI run the check.
  Generated files are committed, so each theme folder installs on its own.
- Mart and Norm are added to the theme list for the new tree only; their CSS stays their own.

## Data, hooks and interfaces
No change to hooks, REST or the database. New or changed: `src/classic/`, the generator (renamed), its test
(`tests/build-theme-files.test.js`, the CSS test moves into it), npm scripts, the hook, a CI step, the README section.

## Security and privacy
None: build-time text substitution of files already in the repository.

## Languages
No new strings. Text domains stay per theme (`pure`, `volt`, ...) because the placeholder is replaced before the files
are written; `wp i18n make-pot` reads the generated files, so each theme's `.pot` keeps its own references.

## Performance
Identical files at run time apart from one extra docblock line per PHP file.

## Risks and open questions
1. Scope: all five classic themes for PHP and JavaScript. Recommendation: yes; the templates are identical in all five.
2. Renaming the generator and npm scripts. Recommendation: rename now, so the name matches what it does.
3. Where the "generated" notice lives. Recommendation: a `{{generated}}` line inside the existing docblock, as above,
   not a comment before `<?php` (that would break the file-comment rule).
4. `header.php`, `inc/woocommerce.php` and `searchform.php` of Mart and Norm differ a lot. Recommendation: whole-file
   overrides for them, shared files only for what Pure, Volt and Folio have in common; a file is shared only when it
   removes real duplication.
5. `functions.php`: Recommendation: shared file with slots for the per-theme parts (menus, logo size, theme supports).
6. Risk: a shared change alters one theme by accident. Mitigation: AC6 and AC7 at every step, one group of files per
   commit.

## Slices
1. Spec approved; generator extended and renamed, tests (AC1 to AC5), npm scripts, hook and CI.
2. The files identical in all five themes (templates, template parts, `navigation.js`, company and legal patterns).
3. `functions.php`, `inc/woocommerce.php`, `searchform.php` and `header.php` with slots or overrides.
4. `home-hero.php`, `home-highlights.php`, `home-picks.php`.
5. README section, change log, spec Implemented.

## Change log
- 2026-12-21: drafted after measuring the duplication; waiting for the owner's approval of the open-question
  recommendations.
- 2026-12-21: approved with all six recommendations.
- 2026-12-21: slice 1 done (generator generalised and renamed, tests AC1 to AC5, scripts, hook, CI). Slice 2 done: 13
  files (templates, template parts, `navigation.js`) and 7 patterns are shared by the five themes; Mart overrides
  the About and Contacts patterns. Each generated file differs from the old one by only the two docblock lines
  (200 inserted lines, none removed). AC6: the server HTML of 22 pages (home, shop, product, company pages, blog post,
  cart, checkout, account, wishlist, compare, search, 404, an English page, a category) from freshly seeded content is
  identical before and after for all five themes; the blog index is left out because posts with the same date come in
  random order. AC7: layout, a11y, pages, comments, catalog cart, contact form, plain permalinks, search field and
  responsive specs: 133 to 135 passed on each of the five themes; `composer lint`, `composer phpstan` and `npm run
  lint` pass. `home-picks.php` stays for slice 4 (Mart and Norm differ).
- 2026-12-21: slice 3 done. `searchform.php` and `functions.php` are shared by all five themes (the condition for the
  shop stylesheet is now `needs_shop_styles()`, which Mart and Norm extend through a slot to include the home page; an
  earlier idea, a flag variable, was rejected by PHPStan as a constant condition). `header.php` and `inc/woocommerce.php`
  are shared by Pure, Volt and Folio (Volt and Folio fill a slot with their placeholder image filter) and overridden
  whole in Mart and Norm. Small harmless normalisations: the `html5` support line sits in the same place in every
  theme, the logo filter string is written the same way, the search form docblock has one wording. AC6: server HTML of
  22 pages after a fresh seed is identical for all five themes. AC7: layout, a11y, pages, comments, catalog cart,
  contact form, search field, suggest, custom logo and responsive specs: 149 to 151 passed on each theme; PHP lint,
  PHPStan and ESLint pass.
- 2026-12-21: slice 4 done in a narrower form (agreed with the owner): `home-picks.php` is shared by Pure, Volt and
  Folio and overridden in Mart and Norm; `home-highlights.php` is shared by Pure, Folio and Norm and overridden in Volt
  and Mart (only the tile colour differs). `home-hero.php` stays per theme: each theme has its own hero design, so
  sharing it would remove no duplication. Server HTML of 22 pages identical on all five themes; layout, a11y, pages,
  responsive and catalog layout specs: 116 to 118 passed on each theme. Slice 5 done: README section "Editing the
  shared theme files". Spec implemented.
