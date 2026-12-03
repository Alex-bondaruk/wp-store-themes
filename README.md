# wp-store-themes

Prototype store templates to show to prospective clients. Static HTML/CSS pages (no build step, no external
assets) that demonstrate different storefront directions for any kind of products. The chosen direction is later
implemented as a WordPress + WooCommerce theme (see `wp-store-base`).

- `prototypes/templates/<slug>/` one folder per direction: `index.html` (home) and later catalog, product, cart, contacts.
- `prototypes/shared/base.css` reset and helpers shared by all templates (image placeholders, reduced-motion handling).
- `prototypes/index.html` gallery that links every template.
- `docs/research.md` the store research and the reasoning behind the directions.

Open `prototypes/index.html` in a browser. Placeholders are gradients, so the pages work offline. Content is demo text.
Animations respect `prefers-reduced-motion`.

## Running the real themes

```
cp .env.example .env        # adjust WP_PORT and WP_URL if 8080 is taken
docker compose up -d --wait
scripts/install.sh          # WordPress, WooCommerce, SCF, activates the theme from project.conf
scripts/seed-pages.sh       # pages, menus, blog posts and demo products (idempotent)
npm run test:e2e
```

Themes live in `wp-content/themes/<slug>` (first: `pure`), the shared plugin in `wp-content/plugins/store-kit`.
