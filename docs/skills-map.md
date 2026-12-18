# Skills map: what was taken from WordPress/agent-skills

Source: [WordPress/agent-skills](https://github.com/WordPress/agent-skills) (GPL-2.0-or-later); all 19 skills were
read in December 2026. The external skills are **not installed**: ours are rewritten, adapted to our stack
(classic themes, one block theme and a WooCommerce plugin, Docker without wp-env) and extended with what they lack. Their content was
gathered from summaries of SKILL.md/references; the `*.mjs` scripts and some references were not read, so verify
against the original before relying on a specific detail.

## Taken and adapted (own skill)

| External | Ours | What changed |
|---|---|---|
| wp-plugin-development | `wp-plugin-core` | + WooCommerce/HPOS, Brain Monkey tests, theme/plugin boundary, i18n rule |
| wp-rest-api | `wp-rest-api` | + boundary with WC REST/Store API, our namespace |
| wp-phpstan | `wp-phpstan` | + our layout, WC stubs |
| wp-wpcli-and-ops | `wp-ops` | + docker compose wpcli, search-replace protocol, WC specifics |
| wp-performance | `wp-performance` | + local commands, production rules, cache never serves someone else's data |
| (no equivalent) | `wp-plugin-vetting` | written by us: the external set covers writing plugins, not choosing third-party ones |
| (no equivalent) | `wp-classic-theme` | the external ones cover block themes only; classic-theme rules written by us |
| wp-project-triage, wordpress-router | `CLAUDE.md` + `wp-feature-flow` | our project is one known repo - a repo-type detector is not needed |

## Deliberately skipped (and when to revisit)

| External | Why not now | Revisit trigger |
|---|---|---|
| wp-block-themes, wp-patterns | Five of the six themes are classic; Frame (block) was built from the WordPress and WooCommerce Blocks docs | The next substantial Frame work: then write a `wp-block-theme` skill from these |
| wp-block-development, wp-interactivity-api | No custom blocks | The first custom block / Interactivity API interactivity |
| wp-abilities-api, wp-ability-development, wp-abilities-audit, wp-abilities-verify | No agent/MCP scenario; first check what WooCommerce already provides | A need to expose the store to agents |
| wp-env | We have our own Docker stack | Never, unless the environment changes; idea worth keeping: Xdebug port 9003 + pathMappings |
| wp-playground, blueprint | No MySQL/WC data - unsuitable for a store | One-off demos / reproducing bugs |
| wp-plugin-directory-guidelines | The plugin is private, not headed for WordPress.org | A decision to publish the plugin; then also naming rules (`X for WooCommerce`, no `woo-` slug) |
| wpds | Only for React/blocks on @wordpress/ui | A custom React UI |

## Gaps no external skill closes (and we noted)

- WooCommerce specifics (HPOS, `wc_*`, Store API) - taken from the WooCommerce docs and recorded in our skills.
- The classic theme - our `wp-classic-theme`.
- Found while reading: `store-kit` did not declare HPOS compatibility; fixed in `Compat::declare_hpos()`.
