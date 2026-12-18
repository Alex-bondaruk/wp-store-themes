# ADR 0001: How content managers edit content

- Status: **Accepted in part**: items 1 and 5 hold; items 2 to 4 (ACF Free, a settings page of our own, ACF Pro as the upgrade path) are superseded by ADR 0003, where the owner chose Secure Custom Fields on 2026-12-02
- Date: 2026-12-02

## Context

Every template in this catalog must let a content manager (not a developer) change texts, images, banners,
contacts and structured data without breaking the layout. Candidate tools: native blocks and patterns, ACF Free,
ACF Pro (paid), custom admin screens.

Facts checked on 2026-12-02:
- ACF Free has no Repeater, Flexible Content, ACF Blocks or Options Page; these are ACF Pro
  ([overview](https://wordpress.org/plugins/advanced-custom-fields/)).
- ACF's Block Bindings integration (6.8.1+) needs ACF Pro and WordPress 6.7+
  ([ACF docs](https://www.advancedcustomfields.com/?p=756264)).
- Since WordPress 7.0, unsynced patterns insert in content-only mode by default, which keeps the layout fixed while
  text and media stay editable ([make.wordpress.org](https://make.wordpress.org/core/2026/03/15/pattern-editing-in-wordpress-7-0/)).
- Native blocks and patterns need no extra plugin; ACF blocks are PHP-rendered and edited in a side panel, which
  suits fast delivery, while native blocks give inline editing ([discussion](https://inside.wpriders.com/native-vs-acf-blocks-a-wpriders-dev-analysis/);
  vendor-written sources lean towards their own product).
- Not verified: how ACF fields behave inside content-only patterns on WordPress 7.0.

## Decision

1. **Page content = native blocks and theme patterns.** Each page section (hero, benefits, FAQ, contacts block,
   banners) is a pattern registered by the theme and inserted in content-only mode. Content managers change text,
   links and images but cannot break the layout. Shop templates (catalog, product, cart, checkout, account) are PHP
   templates that content managers never edit.
2. **ACF Free for structured data**: extra product fields, badges, delivery notes, per-page options. Not used as a
   page builder, and no Pro features without the owner's approval.
3. **Site-wide settings** (phone, address, socials, announcement bar) live on a small settings page of the core
   plugin, because ACF Options Pages are Pro.
4. **Repeating items**: FAQ uses core Details blocks, benefits use Columns patterns. When a client needs real
   repeaters or flexible sections, the documented upgrade path is ACF Pro (a paid licence, per-client decision).
5. **Default content**: `scripts/seed-pages.sh` creates every page with lorem ipsum and demo products so a template
   can be shown and tested immediately.

## Consequences

- No paid plugin is required; content managers use the normal block editor.
- Fewer dependencies than an ACF-blocks approach, and good editor performance.
- True repeaters are limited until ACF Pro is bought; this is stated to clients up front.
- Each pattern needs a screenshot test and an editor check (content-only behaviour).

## Open question for the owner

Is a paid ACF Pro licence acceptable for client projects that need repeaters, options pages or ACF blocks?
