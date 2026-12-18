# WordPress store lifecycle: plan and quality gates

The single source of truth for the agents (`.claude/agents`) and skills (`.claude/skills`).
Principle: every phase has an **entry** (what must be ready), **work**, **gates** (what is verified, and how)
and an **owner**. Moving on requires green gates. Automate wherever a command exists.

Status legend: ✅ provided by the base · 🟡 partly · ⬜ per project (to do). Copy this file into the project and
update the statuses as the project advances.

## Phase 0. Definition

| What | Gate | Owner | Status |
|---|---|---|---|
| Goal, audience, market, languages, currency, assortment | Written in `docs/` and `project.conf` | human + wp-architect | ⬜ |
| Legal: company form, offer agreement, privacy policy, returns, warranty | Texts supplied by the owner, never invented | human | ⬜ |
| Real data: contacts, company details, shipping tariffs, delivery and payment API keys | Kept in `.env` / WooCommerce, not in code | human | ⬜ |

## Phase 1. Prototype and design

| What | Gate | Owner | Status |
|---|---|---|---|
| Tokens (colors, radii, font), components | Design file (`FIGMA_FILE_KEY`); tokens = `theme.json` presets and custom values (`--wp--preset--*`, `--wp--custom--*`) | wp-designer | ⬜ |
| Mobile and desktop screens: home, catalog, product, cart, checkout | Mockups, or verified theme screenshots | wp-designer | ⬜ |
| Accessibility: contrast >= 4.5:1, focus, touch targets >= 44px | Screenshot/axe checks | wp-designer, wp-qa | ⬜ |
| Real photos and logo | Files from the owner | human | ⬜ |

## Phase 2. Hosting, environments, CI/CD

| What | Gate | Owner | Status |
|---|---|---|---|
| Local: Docker (WP, PHP 8.3, MariaDB) | `docker compose up -d` + `scripts/install.sh` from scratch | wp-devops | ✅ |
| Configuration as code | `scripts/configure.sh` is idempotent (run twice, no changes) | wp-devops | ✅ |
| CI: PHPCS, PHPStan, PHPUnit, ESLint/Stylelint, spec traceability, dependency audit, E2E | Green `.github/workflows/ci.yml` on PRs | wp-release | ✅ |
| Hosting choice (PHP 8.3, MariaDB, HTTPS, backups, object cache) | Owner decision, ADR; versions documented | human + wp-devops | ⬜ |
| Environments: local -> staging -> production; staging never holds production data | Separate `.env` files, no demo seeds on production | wp-devops | ⬜ |
| Deployment: artifact from git, no manual edits on the server | Deploy script/workflow plus rollback | wp-release | ⬜ |
| Backups of DB and `uploads` + **verified restore** | Restore test on staging every release | wp-devops | ⬜ |
| Secrets | `.env` in `.gitignore`; CI secrets in GitHub Secrets | everyone | ✅ |

## Phase 3. Architecture and skeleton

| What | Gate | Owner | Status |
|---|---|---|---|
| Boundary: **theme = presentation, plugin = logic**; prefixes and text domains from `project.conf` | Review: no business logic in the theme | wp-architect, wp-code-reviewer | ✅ |
| Data model: standard tables + HPOS; custom tables only with proven need | An ADR in `docs/adr/` before the first migration | wp-architect | ⬜ |
| WooCommerce compatibility: HPOS declared by the plugin | `Compat::declare_hpos()`; plugin listed as compatible | wp-plugin-developer | ✅ |
| Languages: Polylang default + second; English source strings with translations in `.po` | `scripts/i18n.sh`; product translation needs the paid add-on (ADR) | wp-architect | 🟡 |
| Plugin policy: registry and vetting | `docs/plugins.md`, `wp-plugin-vetting` skill, pinned versions | wp-architect | ✅ |

## Phase 4. Development in slices (one feature = one vertical slice)

Every slice goes through: **spec -> test -> code -> lint -> browser check -> commit** (the `wp-feature-flow` skill).

1. A spec in `docs/specs/` (template and rules there): goal, non-goals, acceptance criteria with IDs; approved by a human before code.
2. Test first for plugin logic (Brain Monkey, `tests/Unit`) and flows (Playwright, `tests/e2e`). For the theme, screenshots at 1440/700/390.
3. Code: logic -> plugin, presentation -> theme; no duplication, no raw SQL where a WP/WC API exists.
4. `composer lint`, `composer test`, `composer phpstan`, `npm run lint`, `scripts/check-specs.sh` are green.
5. Check manually on the live local site (green tests do not prove the site changed).
6. One commit = one minimal meaningful change, Conventional Commits in English, explaining what and why.

## Phase 5. Quality: what is checked automatically

| Layer | Tool | Status |
|---|---|---|
| PHP style | PHPCS + WPCS + PHPCompatibilityWP | ✅ |
| JS/CSS style | @wordpress/scripts (ESLint, Stylelint, Prettier) | ✅ |
| Unit tests | PHPUnit 11 + Brain Monkey | ✅ |
| Static analysis | PHPStan level 5 + szepeviktor/phpstan-wordpress + WooCommerce stubs | ✅ |
| Spec traceability | `scripts/check-specs.sh`: criteria of Implemented specs are referenced by tests | ✅ |
| Dependency audit | CI job: `composer audit`, `npm audit --omit=dev` block; full `npm audit` informational | ✅ |
| E2E: catalog -> cart | Playwright against a fresh Docker stack in CI | ✅ |
| E2E: checkout, accessibility (axe) | Playwright | ⬜ |
| Integration tests with real WP/WC | WP test suite in Docker | ⬜ |
| Performance | Lighthouse CI, queries per page, Query Monitor locally (`wp-performance`) | ⬜ |
| Pre-commit hook | `.githooks/pre-commit` (lint) | ✅ |

## Phase 6. Release

Checklist (run by the `wp-release-check` skill):
1. CI is green on `main`; no uncommitted changes.
2. Versions bumped; changes described (changelog).
3. Production DB and `uploads` backed up **before** the deploy.
4. Deploy to staging -> smoke test (home, catalog, product, cart, checkout, order email, payment in test mode).
5. Deploy to production in a low-traffic window; `wp cache flush`; `wp rewrite flush` if needed.
6. Smoke test on production; watch errors for 30 minutes; rollback plan ready.

## Phase 7. Operations

Core/plugin updates on staging first, then production; monthly `composer audit` / `npm audit`; verify restore from
backup; monitoring (uptime, PHP errors, response time); personal-data compliance (policy, deletion on request);
off-server backups.

## What agents do NOT do without a human

- Destructive commands (`down -v`, `db reset`, deleting volumes/files), `git push --force`, production changes.
- Made-up contacts, company details, legal texts, prices, tariffs.
- Installing third-party plugins/skills without the `wp-plugin-vetting` checks and a row in `docs/plugins.md`.
- Committing `.env` or any secrets; `--no-verify`.

## Language policy

Repository files (code, comments, docs, agents, skills, commit messages) are English. User-facing strings use English
source text with translations in `.po` files. Site content written to the database follows the default site language.
Chat with the project owner may be in their language.
