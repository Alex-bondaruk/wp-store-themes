---
name: wp-plugin-vetting
description: Checklist for adding, updating or removing a third-party plugin in store-themes - license, maintenance, security history, compatibility, performance, and the registry entry. Use BEFORE installing any plugin and before bumping a pinned version.
---

# Vetting a third-party plugin

A plugin is code we run in production without having written it. Add one only when it clears this list.
The registry is `docs/plugins.md`; pinned versions are in `scripts/plugins.sh`.

## 0. Do we need it?
1. Does WordPress or WooCommerce already do it? Does a small piece of code in `store-kit` do it better?
2. Is the need real now (a slice in progress), or hypothetical? Hypothetical needs wait.
3. Would the feature touch money, personal data or orders? Then the bar is higher and a human approves.

## 1. Evidence (write the findings into the registry or an ADR)
Check each item from a primary source; do not rely on memory. Note what could not be verified.
- **License:** GPL-compatible (GPLv2+/GPLv3). Paid/freemium: what exactly is paid, price, renewal, what happens when the licence lapses.
- **Source:** wordpress.org plugin page or the vendor's official site. Never a nulled or mirrored copy.
- **Maintenance:** last update, "tested up to" covers the running WordPress, requires PHP <= ours (8.3), active installs, support responsiveness.
- **Security history:** known advisories (Patchstack, WPScan, the plugin's changelog); how fast they were fixed.
- **Compatibility:** WooCommerce HPOS declared (for anything touching orders), Polylang behaviour (for anything with user-facing text or content), classic theme.
- **Footprint:** extra database tables and autoloaded options, front-end assets on every page, external HTTP calls, phoning home or tracking. Measure on staging (`wp-performance` skill).
- **Data:** what personal data it stores or sends where (privacy policy impact).
- **Exit cost:** how hard to remove; does it leave data or shortcodes behind.

## 2. Decide
- Record: need, options considered (at least 2, including "no plugin"), decision, who decided.
- Paid plugins, anything touching payments or personal data, and anything with unverified answers above: a human decides. Phrase the question with a recommendation.

## 3. Install (one commit)
1. Add the pinned version to `scripts/plugins.sh` and install it in `scripts/install.sh` / `scripts/configure.sh` with `--version=`.
2. Add the row to `docs/plugins.md` (why, version, license, source, notes).
3. Run `scripts/configure.sh` twice (idempotent), then `composer lint`, `composer test`, `npm run test:e2e`.
4. Check the site in the browser, the PHP error log, and the query count of the key pages.

## 4. Update
Read the changelog, bump the pin, test on a fresh stack (`docker compose down -v` only locally and with confirmation), run E2E, update the registry version. Never update on production first.

## 5. Remove
Deactivate, check the site, delete the plugin and its leftovers, update the registry. Do not leave inactive plugins on disk.

## Never
- Install from an unknown source, or a plugin that is not in `docs/plugins.md`.
- Leave a version unpinned in the scripts.
- Edit a third-party plugin's files (updates erase it); extend it with hooks from `store-kit`.
