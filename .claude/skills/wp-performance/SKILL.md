---
name: wp-performance
description: Diagnosing and improving store-themes performance - baseline, wp profile/doctor, queries, autoload, object cache, cron, external HTTP. Use when a page or the admin is slow, or before a release.
---

# Performance

Principle: **measure -> find the one dominant bottleneck -> fix it -> measure again**. No measurements, no "optimizations".

## Measuring (locally)
1. Fixed scenario: URL, guest/logged-in, same data. Several runs, take the median.
2. TTFB: `curl -o /dev/null -s -w "%{time_starttransfer}\n" http://localhost:8080/shop/`.
3. WP-CLI doctor (`wp package install wp-cli/doctor-command` if needed): `wp doctor check --all --spotlight` - autoload, `WP_DEBUG`, `SAVEQUERIES`.
4. Profile: `wp profile stage --url=http://localhost` (bootstrap / main_query / template), then `wp profile hook` for heavy hooks. Install `wp-cli/profile-command` locally only.
5. Query Monitor is a local dev plugin; never enable it on production.

## Where it usually hurts
- Queries: N+1 in product-card loops (per-product data - fetch in bulk or cache), heavy `meta_query`, missing indexes.
- Autoloaded options: large blobs in autoload are the top cause of a slow start.
- Object cache: persistent (Redis) on production; in code use `wp_cache_*` / transients for expensive computations.
- External HTTP (delivery services, payment acquirer): timeouts, response caching, never in the render path.
- Cron/Action Scheduler: spikes, duplicates, heavy work outside the user request.
- Front end: images (size, `loading=lazy`, WebP), fonts (self-hosted, `font-display`), minimal JS.

## Rules
- One "before" and "after" measurement in the commit message.
- Risky changes go behind a switch or roll out gradually. On production: no plugin installs, no `SAVEQUERIES`, no load tests and no `cache flush` under traffic without permission.
- Do not trade correctness for speed: a cache must never serve someone else's cart or prices.

## Release gate
Lighthouse (mobile) and the number of queries on key pages are still open gaps in `docs/lifecycle.md` (phase 5).
