# wp-store-themes

Prototype store templates to show to prospective clients. Static HTML/CSS pages (no build step, no external
assets) that demonstrate different storefront directions for any kind of products. The chosen direction is later
implemented as a WordPress + WooCommerce theme (see `wp-store-base`).

- `prototypes/templates/<slug>/` one folder per direction: `index.html` (home) and later catalog, product, cart, contacts.
- `prototypes/shared/base.css` reset and helpers shared by all templates (image placeholders, reduced-motion handling).
- `prototypes/index.html` gallery that links every template.
- `gallery/` static page with screenshots of the six WordPress themes (published to GitHub Pages; re-capture with `scripts/capture-gallery.sh`).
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

Themes live in `wp-content/themes/<slug>`, the shared plugin in `wp-content/plugins/store-kit`:

| Theme | Direction | Spec |
|---|---|---|
| `pure` | clean minimal, light | `docs/specs/0001-theme-pure.md` |
| `volt` | dark, high contrast, animated hero | `docs/specs/0002-theme-volt.md` |
| `folio` | warm editorial, serif, split hero | `docs/specs/0003-theme-folio.md` |
| `mart` | dense marketplace, wide search, category list | `docs/specs/0004-theme-mart.md` |
| `norm` | utility classic, category pills, photo mosaic | `docs/specs/0005-theme-norm.md` |
| `frame` | block theme (Site Editor, WooCommerce Blocks), Pure look | `docs/specs/0010-block-theme.md` |

`THEME_SLUG` (default `pure`, set in `project.conf` or the environment) picks the theme that the install script
activates, the seed script builds pages from, and the E2E specs target (it doubles as the CSS prefix):

```
THEME_SLUG=volt scripts/install.sh     # on a fresh stack; or: wp theme activate volt
THEME_SLUG=volt scripts/seed-pages.sh
THEME_SLUG=volt npm run test:e2e
```

CI runs the whole E2E suite and Lighthouse for every theme (matrix in `.github/workflows/ci.yml`).

## Site logo

The five classic themes show a logo uploaded in Appearance > Customize > Site Identity > Logo in place of the site
name (spec 0027). The name stays as the image's alt text. The header caps the logo at 40 px tall (32 px on phones), so
upload an image about 88 px tall for sharp screens. Volt has a dark header: upload a light logo. Frame, the block
theme, uses the Site Logo block in the Site Editor.

## Editing the CSS of Pure, Volt and Folio

The stylesheets `main.css`, `shop.css`, `product.css`, `checkout.css` and `account.css` of Pure, Volt and Folio are
generated; do not edit them in the theme folders. Edit the sources in `src/classic-css/` (spec 0028):

- `shared/<file>.css` is written once for all three themes, with `{{p}}` where the class prefix goes (`.{{p}}-header`).
- `<theme>/<file>.css` holds what only that theme has or changes; it is added after the shared rules, so it wins.
- `/* {{slot:name}} */` in a shared file marks a place where a theme may add rules in the middle of the cascade, from
  `<theme>/<file>.<name>.css`.

Then run `npm run build:themes` and commit the generated files with the sources. `npm run check:themes` (the pre-commit hook
and CI run it) fails when a generated file is out of date. Mart, Norm and Frame have their own layouts and CSS.

## Outgoing email

Locally and in CI every message goes to **Mailpit** (service `mailpit`; web interface at http://localhost:8025). On a real
host set `STOREKIT_SMTP_HOST`, `STOREKIT_SMTP_PORT`, `STOREKIT_SMTP_SECURE` (`tls`, `ssl` or empty), `STOREKIT_SMTP_USER`,
`STOREKIT_SMTP_PASSWORD`, `STOREKIT_MAIL_FROM` and `STOREKIT_MAIL_FROM_NAME` in the host environment or as constants in
`wp-config.php`; never commit them. The provider and the SPF, DKIM and DMARC records are chosen per client
(`docs/adr/0007-smtp-without-plugin.md`).

