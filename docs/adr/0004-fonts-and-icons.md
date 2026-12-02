# ADR 0004: Fonts and icons

- Status: **Accepted** (owner direction on 2026-12-02: light fonts only, system fonts by default, a custom icon set is welcome)
- Date: 2026-12-02

## Context

Speed is a goal of every template. Web fonts and icon sets are common sources of weight, invisible text and layout
shift. Findings (sources are general guidance, several older than 2026, so measure on our own pages):
- WOFF2 is the format to ship; subsetting to the needed scripts cuts size; `font-display: swap` avoids invisible
  text but can shift layout unless the fallback has similar metrics; preload helps discovery but bypasses
  `unicode-range` ([web.dev font best practices](https://web.dev/articles/font-best-practices),
  [optimize web fonts](https://web.dev/learn/performance/optimize-web-fonts)).
- SVG icons carry image semantics and render sharply; sprites can be cached as one file, inline `<defs>` cannot;
  icon fonts are treated as text and need accessibility care
  ([SitePoint](https://www.sitepoint.com/icon-fonts-vs-svg-debate/), [24 a11y case study](https://24a11y.com/2017/svg-icon-fonts-accessibility-case-study),
  [Cloud Four stress test](https://cloudfour.com/thinks/svg-icon-stress-test)).
- Not verified here: `size-adjust` fallback tuning (check in the first implementation).

## Decision

1. **Text:** system font stack by default (zero requests). A template may add **at most one** self-hosted text font:
   WOFF2, subset to Latin and Cyrillic, at most two files and 60 KB in total, `font-display: swap`, with a
   metric-adjusted fallback to limit layout shift. No third-party font CDNs.
2. **Icons:** one **SVG sprite** (a single cached file) referenced with `<use>`; decorative icons get
   `aria-hidden="true"`, icons that stand alone get an accessible name. A **custom icon set** drawn for the template
   is welcome and ships in the same sprite. No icon fonts.
3. **Check:** an E2E asset test enforces the font budget and the absence of icon fonts (spec 0001, AC11).

## Consequences

- Fast first paint and no font-related layout jumps by default.
- A little more work per icon than dropping in an icon font, repaid by accessibility and sharpness.
- Brand fonts beyond the budget need a recorded exception.
