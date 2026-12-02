# wp-store-showcase

Prototype store templates to show to prospective clients. Static HTML/CSS pages (no build step, no external
assets) that demonstrate different storefront directions for any kind of products. The chosen direction is later
implemented as a WordPress + WooCommerce theme (see `wp-store-base`).

- `templates/<slug>/` one folder per direction: `index.html` (home) and later catalog, product, cart, contacts.
- `shared/base.css` reset and helpers shared by all templates (image placeholders, reduced-motion handling).
- `index.html` gallery that links every template.
- `docs/research.md` the store research and the reasoning behind the directions.

Open `index.html` in a browser. Placeholders are gradients, so the pages work offline. Content is demo text.
Animations respect `prefers-reduced-motion`.
