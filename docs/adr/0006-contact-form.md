# ADR 0006: Contact form without a plugin

- Status: **Accepted** (owner choice on 2026-12-03: "own simple form in store-kit")
- Date: 2026-12-03
- Owner: project owner

## Context
The Contacts page needs a form (name, email, message). The form handles personal data, so the vetting checklist
(`wp-plugin-vetting`) requires a human decision. Facts from `api.wordpress.org` on 2026-12-03:

| Plugin | Version | Active installs | Updated | Requires PHP |
|---|---|---|---|---|
| Contact Form 7 | 6.2.6 | 10,000,000 | 2026-11-23 | 8.3 |
| WPForms Lite | 2.0.5.3 | 5,000,000 | 2026-12-03 | 7.2 |
| Fluent Forms | 6.2.18 | 800,000 | 2026-12-02 | 7.4 |
| Forminator | 1.58.6 | 600,000 | 2026-11-17 | 7.4 |
| Ninja Forms | 3.16.2 | 500,000 | 2026-11-23 | 7.4 |

All run on our PHP 8.3 and WordPress 7.1.5. **Not verified:** security advisory history (Patchstack/WPScan), the number
of database tables and front-end assets each adds, and behaviour with Polylang.

## Options
1. **Own form in `store-kit`** (chosen). Pros: no third-party code or processor; the data path is ours; no assets;
   one markup that the five themes style. Cons: we maintain it; managers cannot change the fields; spam protection is
   simple (honeypot, minimum time, rate limit) rather than a CAPTCHA.
2. **Contact Form 7.** Pros: most widely used, free, no tables of its own, managers edit fields. Cons: one form per
   language, styling for five themes, separate anti-spam integration, shortcodes left behind on removal.
3. **Fluent Forms.** Pros: stores entries in the admin, conditional fields. Cons: part of the features is paid, more
   scripts and tables.
4. **WPForms Lite.** Pros: builder. Cons: paid-version promotion in the admin.

## Decision
Build a small form in the `store-kit` plugin (shortcode `[storekit_contact_form]`). It sends one email and stores
nothing. When a client project needs editable fields or stored entries, a plugin is vetted for that project; Contact Form 7
is the first candidate. The email transport (SMTP) remains the open need listed in `docs/plugins.md`: without it
`wp_mail` may fail on the host.

## Consequences
- No new row in the plugin registry; the open-needs table says the contact form is covered by `store-kit`.
- Spam protection is modest by design; add a CAPTCHA (Cloudflare Turnstile) if real spam appears.
- The privacy policy of a real client must mention that the form sends name, email and message by email.
