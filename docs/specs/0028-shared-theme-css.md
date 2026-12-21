# Spec 0028: One source for the CSS that Pure, Volt and Folio share

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-21
- Approved: 2026-12-21 by the project owner (recommendations in the open questions accepted)
- Related: specs 0001 to 0003 (Pure, Volt, Folio), the audit of 2026-12 (finding: the same CSS is kept three times)

## Context
Pure, Volt and Folio are three looks on one layout. Their stylesheets (`main.css`, `shop.css`, `product.css`,
`checkout.css`, `account.css`, about 9,700 lines in all) are almost the same file three times, with only the class
prefix changed (`.pure-header` against `.volt-header`). Measured on 2026-12-21, after the prefix is normalised:
`account.css` is identical in all three, `shop.css` differs in one rule, `product.css` and `checkout.css` in a handful,
and in `main.css` about 95% of the rules are common. What really differs is the header, the hero, a few checkout
details and some rules only Volt has. Every fix to the cart, the header or the checkout is made three times and the
themes drift apart without anyone deciding it. Mart, Norm and Frame have their own layouts and are not involved.

## Goal
A rule that all three themes share is written once. Each theme still ships its own plain CSS files, with no build
step on the host and no change in what the visitor sees.

## Non-goals
- Mart, Norm, Frame: different layouts.
- Sharing the CSS through the `store-kit` plugin or one common class prefix (renaming classes in every template and
  test is a large, risky change with no gain for the visitor).
- Changing how any page looks. This is a refactor: the rendered result stays the same.
- The duplicated `navigation.js` and PHP helpers. Same idea, separate spec if wanted.

## Scenarios
- A maintainer fixes the cart table once, runs one command, and the three themes get the fix.
- A maintainer changes only Volt's header: the change goes into Volt's own file and the other two do not move.
- Someone edits a generated file by hand: the check fails in the commit hook and in CI and says which file and what to
  edit instead.
- A client receives the Folio theme alone: it is a normal theme folder with ordinary CSS files.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0028-AC1 | Given the shared and the per-theme sources, when the build runs, then each of the three themes gets its five stylesheets and a second run changes nothing | `tests/build-theme-css.test.js` |
| S0028-AC2 | Given a theme, when its stylesheet is generated, then every `{{p}}` is replaced by that theme's prefix and no other theme's prefix appears in it | `tests/build-theme-css.test.js` |
| S0028-AC3 | Given the per-theme file of a theme, when the build runs, then its rules come after the shared rules and win over them | `tests/build-theme-css.test.js` |
| S0028-AC4 | Given a generated file edited by hand (or a source changed without a rebuild), when the check runs, then it fails and names the file | `tests/build-theme-css.test.js` |
| S0028-AC5 | Given a generated file, when it is opened, then its first lines say it is generated and name the sources | `tests/build-theme-css.test.js` |
| S0028-AC9 | Given a shared file with a slot marker, when a theme has a file for that slot, then its rules appear at the marker, and a theme without one gets nothing; a slot file no shared file marks is an error | `tests/build-theme-css.test.js` |
| S0028-AC6 | Given the migration, when the old and the new stylesheets of each theme are compared rule by rule (comments and whitespace ignored), then no rule is added, lost or changed | `manual: one-off comparison script run at each migration step, result recorded in the change log` |
| S0028-AC7 | Given the migrated themes, when the layout, accessibility, focus ring, checkout contrast and responsive specs run on Pure, Volt and Folio, then they pass as before | `manual: the existing E2E specs are the evidence, run per theme at each step and again in CI` |

## Design and behaviour
- Sources in `src/classic-css/`: `shared/<file>.css` written with `{{p}}` where the prefix goes, and
  `<theme>/<file>.css` for what only that theme has or changes. The generator writes
  `wp-content/themes/<theme>/assets/css/<file>.css` as the shared file (prefix filled in) followed by the theme's own
  file, so the theme's rules come later and win at equal specificity.
- Slots: a theme sometimes needs rules in the middle of the cascade (Volt's dark-scheme element rules must come before
  the component rules that override them). A shared file can carry a marker line `/* {{slot:name}} */`; the generator
  replaces it with `<theme>/<file>.<name>.css`, or with nothing. A slot file with no marker is an error.
- Rules that exist in all three themes but with different declarations stay in the shared file in their most common
  form; the odd theme overrides them in its own file. Nothing is merged by guesswork: each override is a rule the
  maintainer can see.
- `scripts/build-theme-css.js`: `node scripts/build-theme-css.js` writes the files, `--check` writes nothing and exits
  non-zero when a committed file differs from what the sources produce. Node, because the repository already uses it
  for tooling and CI has it; no new dependency (plain string replacement).
- Generated files start with a comment that names the sources (`src/classic-css/shared/<file>.css` and the theme's own
  file) and says not to edit.
- `npm run build:css` runs the build; `.githooks/pre-commit` and the CI lint job run `--check`. The generated files are
  committed, so a theme folder stays installable on its own and the host never builds anything.
- Stylelint and Prettier keep covering the generated files; the sources are covered too.
- `style.css` headers, `theme.json` and the enqueue order do not change.

## Data, hooks and interfaces
No change to PHP, hooks, REST or the database. New: `src/classic-css/`, `scripts/build-theme-css.js`,
`tests/build-theme-css.test.js` (Node's built-in test runner, `node --test`), an `npm` script and a CI step.

## Security and privacy
None: build-time text substitution of files already in the repository; nothing is fetched or run on the host.

## Languages
No strings.

## Performance
The visitor receives the same CSS as before, byte for byte after the header comment (one line per file). No new request.

## Risks and open questions
1. Language of the generator. Recommendation: Node, as above.
2. Where the sources live. Recommendation: `src/classic-css/` at the repository root, outside the theme folders, so
   a theme zip never contains sources.
3. How the pre-commit hook handles drift. Recommendation: the hook only checks and tells the maintainer to run
   `npm run build:css`; it does not rewrite or stage files on its own.
4. How the three versions of the 15 rules that differ in `main.css` (header, hero, search field) are split.
   Recommendation: the shared file takes the form Pure uses (it has no rules of its own), Volt and Folio keep their
   differences in their own files; this is decided file by file during the migration and listed in the change log.
5. Risk: a shared rule changes the look of a theme by accident. Mitigation: AC6 and AC7 at every step, and one file
   migrated per commit.

## Slices
1. Spec approved; generator, `--check`, tests for AC1 to AC5 on small sample sources, `npm` script, hook and CI step.
2. Migrate `account.css` (identical) and `shop.css` (one differing rule); AC6 and AC7 on the three themes.
3. Migrate `product.css` and `checkout.css`.
4. Migrate `main.css` in parts (base and components, then header and hero, then Volt's extras).
5. Documentation: where to edit CSS (README, contributor note), change log; spec Implemented.

## Change log
- 2026-12-21: drafted after measuring the duplication; waiting for the owner's approval of the open-question
  recommendations.
- 2026-12-21: approved with all five recommendations.
- 2026-12-21: slice 1 done (generator, tests, hook, CI). Slice 2 done: `account.css` is one shared source (identical in
  the three themes); `shop.css` is shared with one Folio override (product image ratio 4 / 5 instead of 1). AC6 is
  checked on effective declarations per selector and media context (a rule that only moved or merged does not count as
  a change); the comparison script is not committed, the result is "same" for all six files. Layout, catalog layout,
  a11y, focus ring, checkout contrast, catalog cart and pages specs: 119 passed on each of the three themes.
- 2026-12-21: slice 3 done: `product.css` (Volt: tab and review button rules; Folio: 4 / 5 gallery ratio) and
  `checkout.css` (Volt: error colours, payment box text, the dark-scheme and Select2 block) are shared with per-theme
  files. Comparison "same" for all six files; layout, catalog layout, a11y, focus ring, checkout, checkout contrast,
  catalog cart, comments, gallery, lightbox, pages and sticky cart specs: 148 passed on Pure, 143 on Volt and Folio.
- 2026-12-21: slice 4 design change found by a computed-style snapshot: Volt's dark-scheme block cannot be appended at
  the end (it then beats component rules of equal specificity that used to come later). Added slots (AC9). The slot
  `theme-extras` in `main.css` sits where Volt's dark block and Folio's editorial header block used to be.
- 2026-12-21: slice 4 done in one step instead of three parts: the differences in `main.css` are small (Volt: hero glow,
  header background, search field, dark-scheme block, status colours; Folio: editorial hero and header, breadcrumb
  colour), so each theme's changes sit in its own `main.css` plus the `theme-extras` slot file. AC6 was checked with
  a computed-style snapshot (about 70 properties of every element, 15 pages, 1280 and 390 px, three themes) taken from
  the old and the new CSS on the same data: identical apart from the random related products on the product page.
  Layout, catalog layout, a11y, focus ring, checkout contrast, motion, anchor offset, custom logo, search field, sale
  badge, stock notice, shipping progress and pages specs: 153 (Pure), 156 (Volt), 155 (Folio) passed.
- 2026-12-21: slice 5 done: README section "Editing the CSS of Pure, Volt and Folio". Spec implemented. Not done on
  purpose: the duplicated `navigation.js` and PHP helpers (non-goal).
