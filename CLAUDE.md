# store-themes

Catalog of WordPress + WooCommerce store themes shown to prospective clients. Each direction is a real theme in
`wp-content/themes/<slug>`, built on the shared `store-kit` plugin, with the full page set and demo content.
A chosen theme is later copied into a client project created from `wp-store-base`. Static prototypes: `prototypes/`.

## Structure
- `project.conf` - parameters (slugs, prefixes, languages, market) read by the scripts
- `wp-content/themes/<slug>` - six themes, presentation only: classic `pure` (clean minimal), `volt`, `folio`, `mart`, `norm` and the block theme `frame`; each has namespace `<Theme>\Theme` (for example `Pure\Theme`) and a text domain equal to its slug
- `wp-content/plugins/store-kit` - business logic, namespace `StoreKit`, domain `store-kit`
- `.claude/agents` - subagents (architect, designer, theme/plugin-developer, code-reviewer, security-auditor, qa, devops, release)
- `.claude/skills` - `wp-feature-flow` (every new feature), `wp-release-check` (release), `wp-plugin-core`, `wp-classic-theme`, `wp-rest-api`, `wp-phpstan`, `wp-ops`, `wp-performance`, `wp-plugin-vetting` (before any third-party plugin); source map in `docs/skills-map.md`
- `docs/specs/` - feature specs (spec-driven development): no feature without an approved spec; criteria `S<NNNN>-AC<n>` are referenced by tests; `scripts/check-specs.sh` enforces it
- `docs/adr/` - architecture decisions; `docs/plugins.md` - plugin registry (only listed plugins may be installed), versions pinned in `scripts/plugins.sh`
- `docs/lifecycle.md` - site lifecycle plan and quality gates; `docs/plan.md` - catalog plan; `docs/pages.md` - page set; start every new task there

## Commands
- `docker compose up -d` - start (first `cp .env.example .env`)
- `scripts/install.sh` - first install; `scripts/configure.sh` - plugins, languages, store settings (idempotent)
- `scripts/seed-pages.sh` - every page, menu and blog post from the theme patterns, then demo products (idempotent; never on the live site)
- `scripts/seed-demo.sh [--clean]` - demo products for development and E2E (never on the live site); the seed scripts refuse to run when `WP_ENVIRONMENT_TYPE` is `production` (the local stack sets `local`; `STOREKIT_ALLOW_SEED=1` overrides on purpose)
- `scripts/i18n.sh` - regenerate `.pot` files and compile `.mo` for the theme and plugin
- `docker compose run --rm wpcli wp <cmd>` - WP-CLI
- `composer lint` / `composer lint:fix` - PHP style; `composer test` - PHPUnit (Brain Monkey); `composer phpstan` - static analysis (level 5)
- `npm install`, `npm run lint` / `npm run format` - JS/CSS style
- `scripts/check-specs.sh` - every criterion of an Implemented spec is referenced by a test (or marked `manual:`)
- `npm run test:e2e` - Playwright E2E against the running site (needs demo products; `E2E_BASE_URL` overrides the URL; first `npx playwright install chromium`)

## Rules
- Language: everything in the repository is English - code, comments, docs, agents, skills, commit messages. User-facing strings have English source text; translations live in `languages/*.po`. Site content in the database follows the default site language.
- Style: WordPress Coding Standards, tab indentation (`.editorconfig`).
- New plugin logic comes with tests in `tests/Unit` (mock WP through Brain Monkey).
- The `.githooks/pre-commit` git hook runs the linters before a commit (enabled by `npm install` or `npm run prepare`). Never bypass it with `--no-verify`.
- One commit = one minimal meaningful change; Conventional Commits, explaining what and why.
- Never commit `.env` or secrets.
- No third-party plugin without `wp-plugin-vetting` and a row in `docs/plugins.md`.
