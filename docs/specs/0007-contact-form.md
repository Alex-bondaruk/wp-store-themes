# Spec 0007: Contact form

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/adr/0006-contact-form.md`, `docs/pages.md`, `docs/specs/0001..0005`

## Context
The Contacts page of every theme shows contact cards but no way to write. The owner chose a small own form in `store-kit`
instead of a plugin (ADR 0006).

## Goal
A visitor writes a message on the Contacts page; the store receives it by email. The same form works in all five themes
and both languages.

## Non-goals
Storing messages in the database or the admin; attachments; CAPTCHA; auto-reply to the visitor; a form builder;
a delivery transport (SMTP is a separate open need).

## Scenarios
- A visitor fills in name, email and message and sees a confirmation.
- A visitor leaves a field empty or mistypes the email and sees what to fix, keeping what was typed.
- A bot fills the hidden field or posts instantly; nothing is sent.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0007-AC1 | Given the Contacts page of any theme and language, when it loads, then it shows a form with name, email and message fields that have labels | `tests/e2e/contact-form.spec.js` |
| S0007-AC2 | Given invalid input (empty field, bad email, too short or too long message), when submitted, then nothing is sent and the visitor sees an error message | `tests/Unit/ContactFormTest.php`, `tests/e2e/contact-form.spec.js` |
| S0007-AC3 | Given valid input, when submitted, then one email goes to the store address from the settings (the site admin address as a fallback) with the visitor as Reply-To, and the visitor sees a confirmation | `tests/Unit/ContactFormTest.php` |
| S0007-AC4 | Given a bad nonce, a filled honeypot field, a submission faster than 3 seconds or more than 3 per 10 minutes from one address, when submitted, then nothing is sent | `tests/Unit/ContactFormTest.php` |
| S0007-AC5 | Given any submission, when it is handled, then no message data is written to the database (the rate limit stores only a hash of the address, for 10 minutes) | `tests/Unit/ContactFormTest.php` |
| S0007-AC6 | Given the Contacts page with the form, when scanned with axe and checked at 1440, 700 and 390 px, then there are no serious violations, no horizontal scroll and touch targets are at least 44 px | `tests/e2e/a11y.spec.js`, `tests/e2e/layout.spec.js` |
| S0007-AC7 | Given the Ukrainian site, when the form is shown, then its labels and messages are in Ukrainian | `manual: open /contacts/ in Ukrainian` |

## Design and behaviour
Plain form, three fields and a button, no JavaScript. Posts to `admin-post.php`, redirects back to the page with a short status
code in the address (`?storekit_contact=sent|invalid|failed`) and shows a message (`role="status"` for success,
`role="alert"` for errors). On an error the typed values are not kept (no data in URLs); the message says what to fix.
Styles live in each theme and use its tokens; the plugin ships no CSS.

## Data, hooks and interfaces
- Class `StoreKit\ContactForm` in `includes/class-contactform.php`: shortcode `storekit_contact_form`, actions
  `admin_post_storekit_contact` and `admin_post_nopriv_storekit_contact`.
- Recipient: `Settings::get( 'email' )`, fallback `get_option( 'admin_email' )`.
- Filter `storekit_contact_form_recipient` to change the address.
- Hidden fields: nonce, honeypot `storekit_website`, signed timestamp.

## Security and privacy
Nonce check, sanitising and length limits on all input, `wp_mail` headers built from validated values only (no header
injection), `wp_safe_redirect`, no output of raw input. The rate limit keys on a hash of the IP address, kept as a transient for
10 minutes. The message is not stored; it exists only in the sent email.

## Languages
English source strings in the plugin; Ukrainian in `store-kit-uk.po`; the heading above the form lives in each theme's pattern.

## Performance
No scripts or styles of its own; one POST per submission.

## Risks and open questions
1. **Email delivery.** Without SMTP the host may not send mail; the form then shows the "failed" message. Fixed by the SMTP need.
2. **Spam.** Honeypot, speed and rate limit stop simple bots only; a CAPTCHA is the next step if needed.
3. **Sending is verified by unit tests and once per run by `tests/e2e/mail.spec.js`** (a valid submission counts against the rate limit; see spec 0008).

## Slices
1. Form class with validation, spam checks and sending, with unit tests.
2. Shortcode output, styles in the five themes, the form on the Contacts pattern.
3. Ukrainian translation, end-to-end tests, all checks.

## Change log
- 2026-12-03: first draft; approved by the owner's choice of an own form (ADR 0006).
- 2026-12-03: implemented; sending is verified by unit tests, delivery on a real host needs the SMTP need from docs/plugins.md.
