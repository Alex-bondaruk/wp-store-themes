# ADR 0002: Custom fields, free alternatives and a custom plugin

- Status: **Superseded by ADR 0003**: the time-boxed spike it asked for was run, and the owner chose Secure Custom Fields on 2026-12-02
- Date: 2026-12-02
- Related: `docs/adr/0001-content-editing-model.md`; in `comp-net`, ADR 0002 (ACF accepted by the owner)

## Context

ACF Free lacks Repeater, Flexible Content, ACF Blocks and Options Pages (ACF Pro). The owner asked whether a free
competitor exists and whether we should write our own plugin.

Findings (2026-12-02, mostly vendor and blog sources, so each claim needs a hands-on check):
- **Secure Custom Fields (SCF)**, a WordPress.org-maintained fork of ACF: its developer docs describe a Repeater
  field ([docs](https://developer.wordpress.org/secure-custom-fields/features/field/repeater/)). Flexible Content,
  Options Pages and Blocks in the free build are not confirmed. It cannot run together with ACF.
- **Carbon Fields**: free, open source, code-first, a nested "Complex" (repeater) field and Gutenberg block support
  ([site](https://carbonfields.net/)). No admin UI to build fields. Current maintenance activity not confirmed.
- **Meta Box**: free core, paid extension bundles (about $49 per year, vendor figure).
- **Pods**: free, donation funded, content-type oriented.
- **OpenFields** and similar new plugins claim free repeaters; they are young and unvetted.
- Add-ons such as RepeaterKit give repeaters on ACF Free or SCF; also unvetted.

Writing our own ACF-like plugin with a dynamic field builder means field types, a repeater UI, conditional logic,
import/export, escaping and permissions, translations, Polylang compatibility and years of maintenance and security
fixes.

## Decision

1. **Do not build an ACF clone.** Client projects define their fields in code (rule already in comp-net ADR 0002),
   so a visual field builder only helps developers, not content managers.
2. **Build a thin internal kit in the core plugin** instead: field definitions in PHP registered with
   `register_post_meta` (`show_in_rest`) and edited through native blocks and Block Bindings; a small settings page
   for site-wide data; repeating items modelled as blocks or patterns.
3. **Keep ACF Free** for the comp-net project as decided by the owner.
4. **Run a time-boxed spike (one day)** for the template catalog: install SCF and Carbon Fields on the demo site and
   check Repeater, Options, Blocks, Polylang behaviour, licence and maintenance. Record the result in a new ADR;
   switch only on evidence.

## Consequences

- No large maintenance burden from a homemade plugin; the small kit is limited to what the templates need.
- Real repeaters may arrive through SCF or Carbon Fields without a paid licence, if the spike confirms it.
- Plugin vetting (`wp-plugin-vetting`) applies to every candidate before it is added to a project.
