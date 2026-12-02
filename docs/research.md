# Store design research and template directions

Goal: study well-known stores, extract design patterns (not visual copies), and use them to build a few prototype
templates that can be shown to a client who wants a new store (standard, modern, popular, animated, static).

## Method

- Public pages only, captured locally with Playwright (1440 px first screen; later also 390 px and inner pages).
  Screenshots stay out of the repository (third-party material); only our notes are committed.
- Sites that answer with bot protection (HTTP 403, challenges) are skipped. We do not work around it.
- What is recorded per store and page: layout and block order, navigation, grid and card style, typography,
  colour use, imagery, motion, conversion elements (promo, trust, delivery), and what is worth reusing.
- Pages per store: home, catalog/listing, product page, cart, pricing/promos, contacts, header and footer.
- Output goes to a pattern library first, then to prototype templates (HTML/CSS first; Figma when the plan limit
  allows, because the Starter plan has a very small MCP call quota).

## Pass 1: home pages of 20 stores (2026-12-02)

| Store | Niche | Result | Pattern worth noting |
|---|---|---|---|
| apple.com | electronics | captured | Light, huge type, horizontal product cards with large product image, little chrome |
| samsung.com | electronics | captured | Dark immersive hero, large media, utility bar, consent modal on top |
| razer.com | gaming | captured | Dark, one accent colour, promo-heavy, thin top nav |
| nothing.tech | electronics | region gate only | Region selector blocks the page, needs a second pass |
| ikea.com | home | captured | Utility bar (ZIP, store), category pill row, mosaic image grid hero |
| allbirds.com | fashion | captured (shipping modal) | Full-bleed lifestyle photo, minimal nav |
| gymshark.com | fashion | captured (consent modal) | Bold condensed type, sale ticker, dark tone |
| glossier.com | beauty | captured | Giant wordmark, full-bleed photography, tiny nav |
| foxtrot.com.ua | electronics UA | captured | Dense marketplace: left category menu, promo carousel, category icon row |
| amazon.com | marketplace | challenge page | Needs another source |
| bestbuy.com, newegg.com, dell.com, rozetka.com.ua, etsy.com, zara.com, asos.com, aesop.com | various | blocked (403) | Skipped; use other public sources later |
| frame.work | electronics DTC | timeout | Retry |

Common obstacles: cookie and region modals cover the first screen; the next pass must dismiss them or capture
below the fold.

## Proposed template directions (to confirm with the owner)

1. **Dense marketplace** (Foxtrot, Rozetka style): left category menu, promo carousel, many categories; static.
2. **Clean tech minimal** (Apple, Framework style): large type, white space, big product cards; subtle motion.
3. **Dark immersive** (Samsung, Razer style): dark theme, one accent, animated hero.
4. **Editorial lifestyle** (Glossier, Allbirds style): photography-led, minimal navigation, light motion.
5. **Utility classic** (IKEA, Best Buy style): utility bar, category pills, filters-first catalog; no animation.

Each direction gets an animated and a static variant of the hero and cards, built from the same tokens so the choice
stays a theme setting rather than a rewrite.

## Next passes

1. Dismiss consent and region modals and capture the first screen and the full page for the captured stores.
2. Add catalog, product page, cart and contacts for each store that allows it, at 1440 and 390 px.
3. Write per-store notes and a pattern library (header, hero, card, filters, product page, cart, footer).
4. Build the prototypes for the confirmed directions.
