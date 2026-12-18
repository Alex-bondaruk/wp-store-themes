---
name: wp-feature-flow
description: Mandatory order for any new feature, theme part or integration in store-themes - from spec to commit. Use at the start of every new task.
---

# New feature in store-themes

Full context: `docs/lifecycle.md` (phase 4). Do the steps in order and do not skip any.

1. **Spec** (`docs/specs/NNNN-slug.md` from `docs/specs/TEMPLATE.md`; process in `docs/specs/README.md`): goal, non-goals, acceptance criteria with IDs `S<NNNN>-AC<n>` (Given/When/Then) and what verifies each. Use the `wp-architect` agent to draft it (and an ADR if the task touches data or architecture). A human approves it (`Status: Approved`) before code. If a human decision is needed (prices, legal, hosting, keys), ask - do not invent. A bug fix or one-line change needs no spec.
2. **Slices**: split into steps, each one commit.
3. **Test first** for plugin logic (`tests/Unit`, Brain Monkey) and for user flows (`tests/e2e`, Playwright). Put the criterion ID (`S0001-AC2`) in the test name or a comment. For the theme, plan screenshots at 1440/700/390; a criterion that stays manual is marked `manual: <reason>` in the spec.
4. **Code**: logic -> `wp-content/plugins/store-kit` (`wp-plugin-core` skill), presentation -> `wp-content/themes/<slug>` (`wp-classic-theme` skill; every theme that opts in). Prefixes, text domains, output escaping, `$wpdb->prepare`, nonce/capabilities for forms. Source strings are English; translations go into the `.po` files (`scripts/i18n.sh`).
5. **Lint and tests**: `composer lint`, `composer test`, `composer phpstan`, `npm run lint`, `scripts/check-specs.sh` - all green.
6. **Check on the live site** (`http://localhost:8080`) with the `wp-qa` agent; for anything security-sensitive (forms, AJAX, payments, orders) also `wp-security-auditor`.
7. **Commit**: Conventional Commits in English, explain what and why, no `--no-verify`, no `.env`.
8. Set the spec to `Implemented`, keeping it in sync with the code in the same commit (behaviour change = spec change); add a line to its change log. Update `docs/lifecycle.md` (phase status) if a status changed.

Stop conditions: a failing test or lint - fix the cause, do not weaken the check; an unknown fact - verify it in the code, do not assume.
