---
name: wp-release-check
description: store-themes release checklist - before deploying to staging or production. Use when the user asks to release/deploy or prepare a release.
---

# Release checklist

Source: `docs/lifecycle.md` (phases 6-7). For every item record evidence (command output), not "done".

**Before the release**
- [ ] `git status` is clean; branch `main`; CI is green (`gh run list --limit 1`).
- [ ] `composer lint`, `composer test`, `npm run lint` are green locally.
- [ ] `composer audit` and `npm audit` - known vulnerabilities triaged.
- [ ] Theme/plugin versions bumped, changelog updated.
- [ ] No demo data or stand-ins for production: `[PLACEHOLDER]`, invented contacts, placeholder tariffs; `WP_DEBUG` is off.
- [ ] Fresh backup of the database and `uploads`; **restore verified** on staging.

**Deploy**
- [ ] Staging first, smoke test: home, catalog, product, cart, checkout, order email, test payment.
- [ ] Rollback plan written before starting.
- [ ] Production in a low-traffic window; cache flushed; `wp rewrite flush` if needed.

**After**
- [ ] Smoke test on production, watch the error logs for 30 minutes.
- [ ] Git tag and release note.

Do not do without human confirmation: any production action, `push --force`, deleting volumes/files. Hosting is not chosen - until then a production release is impossible; stop and report.
