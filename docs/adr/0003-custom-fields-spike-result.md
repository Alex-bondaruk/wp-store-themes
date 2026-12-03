# ADR 0003: Custom fields spike result (ACF Free vs Secure Custom Fields)

- Status: **Accepted**: the owner chose SCF on 2026-12-02 (comp-net switched, see its ADR 0004)
- Date: 2026-12-02
- Related: ADR 0001, ADR 0002; comp-net ADR 0002 (ACF accepted by the owner)

## What was tested

A throwaway stack from `wp-store-base` (WordPress 7.1.5, WooCommerce 11.3.1, Polylang 3.9.2, PHP 8.3). The same
probe script ran against each plugin, then a functional test with a repeater field group and an options page.

| | ACF Free 6.8.12 | Secure Custom Fields 6.9.10 |
|---|---|---|
| Field types registered | 32 | 37 |
| Repeater, Flexible Content, Gallery, Clone | no | **yes** |
| Options pages (`acf_add_options_page`) | no | **yes** |
| Blocks (`acf_register_block_type`) | no | **yes** |
| Local field groups in code | yes | yes |
| Repeater save and read back (2 rows) | n/a | **works** |
| Licence | GPLv2+ | GPLv2+ (author: WordPress.org) |
| Last update on wordpress.org | 2026-11-19 | 2026-11-20 |

Other candidates by wordpress.org metadata: Meta Box 5.15.6 (updated 2026-11-28), Pods 3.3.9.2 (2026-08-31), CMB2
2.13.5 (2026-10-27). Carbon Fields is not distributed as a plugin on wordpress.org (it is a Composer library) and
was not tested hands-on. Metadata checked on 2026-12-02: version 3.6.11 (2026-08-27), licence GPL-2.0-only, 295
open issues, not archived, repeater-style Complex field and block support, but code only (no field builder UI).
It stays a fallback; SCF is preferred because it has a builder UI and an ACF-compatible API.

## Findings

- SCF gives for free what ACF Free withholds (repeaters, flexible content, options pages, blocks) and its ACF
  compatible API means field groups written for ACF run unchanged.
- SCF and ACF cannot run together; SCF deactivates ACF on activation.
- Verified later on the Pure theme (2026-12-03): the options page registered in code opens in the admin, saves
  through the form and its values reach the front end; it works together with Polylang. Option values are **global**
  (the same on `/` and `/en/`), so translatable text belongs in patterns, which are per language, and not in
  settings. Per-language option values would need Polylang Pro or per-language field names.
- Not tested: SCF fields inside content-only patterns (none are used yet) and upgrade safety between SCF releases.
- Risks to weigh: SCF is a fork of ACF maintained by WordPress.org, so its long-term direction depends on that
  maintainer and on the continuing ACF and WP Engine dispute; the vendor of ACF may change terms.

## Proposal

1. **Template catalog**: use **Secure Custom Fields** as the fields plugin, so content managers get repeaters and
   options pages without a paid licence. Keep field groups in code (ACF-compatible API), so a later switch to ACF
   Pro stays possible.
2. **comp-net**: the owner chose official ACF in ADR 0002. Switching is the owner's decision; the data format is
   compatible, so it can be done later without migration of stored values.
3. Keep translatable text out of SCF options (they are global across languages); use patterns for it.
4. Add SCF to the plugin registry with a pinned version after `wp-plugin-vetting`.
