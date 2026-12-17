# ADR 0008: Live demo of the six themes

- Status: **Proposed** (needs an owner decision: it involves hosting cost and a public site)
- Date: 2026-12-17
- Owner: project owner

## Context
Prospective clients see the six themes today as screenshots on GitHub Pages (spec 0006, refreshed from the local
stack). Spec 0006 left a live store for "after the hosting decision". A live demo lets a client click through the
catalog, cart, compare and filters, which screenshots cannot show. Constraints from this repository:
- The themes need WordPress, WooCommerce, Polylang, Secure Custom Fields and the `store-kit` plugin, plus the demo seed
  (`scripts/seed-demo.sh`, `scripts/seed-pages.php`). The store needs a database; the demo must never hold real orders
  or personal data.
- ADR 0004: no external requests from the pages; a demo host must not add trackers.
- `docs/skills-map.md` records that WordPress Playground has no MySQL or WooCommerce data and is "unsuitable for a
  store" in production, but lists it for one-off demos.

**Not verified:** current prices of any host named below, whether Playground runs this exact plugin set and the seed
within its limits, and the traffic a public demo would get. Nothing here was measured.

## Options
1. **Screenshots only (today).** Pros: free, no server, nothing to secure, already automated. Cons: no interaction;
   the compare, filters and cart cannot be tried.
2. **In-browser WordPress (Playground) with a blueprint per theme.** Pros: no server to run or patch; each visitor
   gets a private throwaway copy, so nobody can break the demo or see another visitor's cart; static hosting on GitHub
   Pages could serve it. Cons: first load downloads WordPress into the browser (slow on a phone); it uses SQLite, not
   the MariaDB of production, so behaviour can differ; the seed and plugins must be packaged into a blueprint.
3. **One small server (VPS or container host) running the stack, reset on a schedule.** Pros: the real stack and
   database; one URL per theme or a theme switcher. Cons: a monthly cost, an exposed WordPress to keep updated,
   a reset job, shared cart state between visitors unless sessions are isolated, a domain and HTTPS to manage.
4. **A managed WordPress host with a demo site per theme.** Pros: updates and backups handled. Cons: per-site cost,
   six sites, and host-specific limits on plugins and custom code.

## Recommendation
Keep option 1 and run a time-boxed spike of option 2 for one theme (Pure): package the plugin set and the seed into a
blueprint and measure the first-load time and what breaks. If the spike is acceptable on a phone, publish it beside the
screenshots; if not, choose between options 3 and 4 with real prices. Do not buy hosting before the spike result.

## Decision
Pending the owner. The questions that decide it: is a live demo worth a recurring cost, and is a slower, in-browser
demo acceptable for a first impression?

## Consequences
- No change to the themes or the plugin for option 1 or 2.
- Option 3 or 4 add an operations task (updates, reset, backups) and belong in `docs/lifecycle.md` phase 2 as a
  hosting decision.
- Whatever is chosen must keep the seed free of personal data and the pages free of external requests (ADR 0004).
