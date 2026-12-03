# Spec 0009: Styled comments and product reviews

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/specs/0001-theme-pure.md` (shared theme rules), ADR 0004 (system fonts)

## Context
No theme shows comments: `single.php` never calls `comments_template()`, and WooCommerce product reviews fall back to
unstyled markup. A client with a blog or customer reviews needs both to look like part of the theme.

## Goal
All five themes render post comments and product reviews with the theme's tokens, readable on mobile, accessible, and
without per-theme markup differences.

## Non-goals
Comment moderation features, threaded comment JavaScript beyond what WordPress ships, ratings summary widgets, Gravatar
alternatives, anti-spam plugins (WordPress built-in moderation and the discussion settings stay in charge).

## Scenarios
- A visitor reads a blog post, sees existing comments and leaves one.
- A customer reads the reviews of a product and submits a review with a star rating.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0009-AC1 | Given a post with an approved comment, when it is opened, then the comment author, date and text and the comment form are visible | `tests/e2e/comments.spec.js` |
| S0009-AC2 | Given a post whose comments are closed, when it is opened, then no comment form appears | `manual: comments are open on every seeded post; the template branch is a single WordPress call` |
| S0009-AC3 | Given the comment form, when its fields are measured at 375 px, then each input and the submit button are at least 44 px high and nothing overflows horizontally | `tests/e2e/comments.spec.js` |
| S0009-AC4 | Given a product with an approved review, when the Reviews tab is opened, then the review text and the review form are visible | `tests/e2e/comments.spec.js` |
| S0009-AC5 | Given the post and product pages with comments, when axe runs, then there are no serious or critical violations | `tests/e2e/a11y.spec.js` |

## Design and behaviour
Posts use `comments.php` in each theme (identical markup, class prefix `storekit-comments`): a heading with the count,
the comment list from `wp_list_comments()`, comment navigation and `comment_form()`. Styles live in `main.css`
(post comments) and `product.css` (WooCommerce reviews) and use only theme.json tokens: fields and the submit button
match the contact form, a reply link is a text link with a 44 px target, nested replies are indented a little and not
at all on mobile.

## Data, hooks and interfaces
Theme only: `comments.php`, a `comments_template()` call in `single.php`, CSS. Seed data: one approved comment on
`lorem-post-1` and one review on the first demo product (development only).

## Security and privacy
WordPress escapes comment output and handles nonces and moderation. The cookie-consent checkbox of the comment form is
kept (it stores name and email in a cookie only with consent). Seed comments use a placeholder author and address.

## Languages
Strings come from WordPress core and WooCommerce (already translated into Ukrainian); the comments heading is the core
string "Comments". The themes add no new strings.

## Performance
No new requests or scripts; `comment-reply` is enqueued by WordPress only on posts with threaded comments open.

## Risks and open questions
1. Seeded comments must be recreated idempotently, otherwise repeated seeding multiplies them.

## Slices
1. Spec, `comments.php`, `single.php`, CSS in `pure`, seed data, tests.
2. The same in `volt`, `folio`, `mart`, `norm`.
3. CI; the gallery pages are unaffected.
