# ADR 0007: Outgoing email through environment settings, no plugin

- Status: **Accepted** (owner choice on 2026-12-03: "no plugin, SMTP through the environment, Mailpit locally")
- Date: 2026-12-03
- Owner: project owner

## Context
`wp_mail` relies on the host's mail function, which is often missing or lands in spam. The contact form (spec 0007) and
WooCommerce order emails need a real transport. SMTP credentials open access to customer email, so a human decides.
Facts from `api.wordpress.org` on 2026-12-03:

| Plugin | Version | Active installs | Updated |
|---|---|---|---|
| WP Mail SMTP | 4.10.5 | 4,000,000 | 2026-11-24 |
| FluentSMTP | 2.4.5 | 700,000 | 2026-11-04 |
| Easy WP SMTP | 2.15.1 | 500,000 | 2026-08-12 |
| Post SMTP | 4.0.4 | 300,000 | 2026-11-19 |

**Not verified:** security advisory history, how each plugin stores credentials, tables and autoloaded options.

## Options
1. **Environment settings read by `store-kit`** (chosen). A small class configures PHPMailer from `STOREKIT_SMTP_*`
   variables or constants in `wp-config.php`. Pros: credentials never enter the repository or the database; any
   provider works; no third-party code. Cons: no admin screen, so a developer sets it per site; no delivery log.
2. **FluentSMTP.** Pros: admin screen, many providers, logs. Cons: credentials live in the database, one more dependency.
3. **WP Mail SMTP.** Most installed, but the free version is limited and promotes the paid one.

## Decision
- `StoreKit\Mailer` hooks `phpmailer_init`. When `STOREKIT_SMTP_HOST` is set, mail goes through that server; without it
  WordPress behaves as before. Variables: `STOREKIT_SMTP_HOST`, `_PORT` (default 587), `_SECURE` (`tls`, `ssl` or empty),
  `_USER`, `_PASSWORD`, `STOREKIT_MAIL_FROM` and `STOREKIT_MAIL_FROM_NAME`.
- A constant in `wp-config.php` wins over an environment variable; secrets are never committed and never stored in the database.
- **Mailpit** (MIT, pinned in `docker-compose.yml`) catches all mail on local and CI stacks, so tests can read the sent
  message. It is a development tool and is never deployed.
- The provider (a transactional service or the client's mailbox) is chosen per client.

## Consequences
- The open need "Transactional email (SMTP)" in `docs/plugins.md` is covered by our code; the provider and its DNS records
  (SPF, DKIM, DMARC) are still a launch step per client.
- Failures are written to the PHP error log with the message only, never the credentials.
- Mailpit adds one container to the local stack.
