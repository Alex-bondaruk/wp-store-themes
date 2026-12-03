# Spec 0008: Outgoing email through SMTP and a local mail catcher

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-03
- Related: `docs/adr/0007-smtp-without-plugin.md`, `docs/specs/0007-contact-form.md`

## Context
Mail from the contact form and from WooCommerce needs a real transport in production, and tests need a way to read what was
sent. The owner chose environment settings without a plugin and a local mail catcher (ADR 0007).

## Goal
A site sends mail through the SMTP server named in its environment; local and CI stacks catch every message so a test can
check it.

## Non-goals
An admin screen for SMTP, a delivery log, bounce handling, the production provider and its DNS records, HTML email templates.

## Scenarios
- A developer starts the stack and opens the mail catcher to see the test message.
- An operator sets four variables on the host and the store starts sending through the provider.
- A visitor submits the contact form and the store address receives the message.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0008-AC1 | Given `STOREKIT_SMTP_HOST` is set, when PHPMailer initialises, then it uses SMTP with the host, port, security mode and credentials given (credentials only when a user is set) | `tests/Unit/MailerTest.php` |
| S0008-AC2 | Given no host is set, when PHPMailer initialises, then it is left unchanged | `tests/Unit/MailerTest.php` |
| S0008-AC3 | Given a constant and an environment variable with the same name, when settings are read, then the constant wins | `tests/Unit/MailerTest.php` |
| S0008-AC4 | Given a failed send, when `wp_mail_failed` fires, then the error message is logged and no password appears in it | `tests/Unit/MailerTest.php` |
| S0008-AC5 | Given the local or CI stack, when a visitor submits a valid contact form, then the mail catcher holds one message with the visitor's name in the subject, the message text in the body and the visitor as Reply-To | `tests/e2e/mail.spec.js` |

## Design and behaviour
`StoreKit\Mailer` is read once per mail. Variables: `STOREKIT_SMTP_HOST`, `STOREKIT_SMTP_PORT` (default 587),
`STOREKIT_SMTP_SECURE` (`tls`, `ssl`, or empty for none), `STOREKIT_SMTP_USER`, `STOREKIT_SMTP_PASSWORD`,
`STOREKIT_MAIL_FROM`, `STOREKIT_MAIL_FROM_NAME`. The local stack points them at the `mailpit` container (port 1025, no
authentication, no encryption); its web interface is on port 8025.

## Data, hooks and interfaces
- `includes/class-mailer.php`; hooks `phpmailer_init`, `wp_mail_from`, `wp_mail_from_name` and `wp_mail_failed`.
- `docker-compose.yml`: service `mailpit` (pinned image) and the variables for `wordpress`.
- No database data.

## Security and privacy
Credentials come from the environment or `wp-config.php` only; they are never in the repository, the database or logs.
The mail catcher is bound to the local machine and exists only in development and CI.

## Performance
No cost when SMTP is not configured; one connection per sent message otherwise.

## Risks and open questions
1. **Provider and DNS.** Without SPF, DKIM and DMARC records the mail may reach spam; a launch step per client.
2. **Rate limit in the end-to-end test.** The contact form allows three messages in ten minutes from one address, so the
   test sends one message per run and may fail if the suite is run many times within ten minutes.

## Slices
1. `Mailer` class with unit tests.
2. Mailpit in the Docker stack, environment variables, documentation.
3. End-to-end test of a real send; all checks and CI.

## Change log
- 2026-12-03: first draft; approved by the owner's choice of "no plugin, SMTP through the environment".
- 2026-12-03: implemented; a real send is verified locally against Mailpit. The production provider and DNS records remain a launch step per client.
