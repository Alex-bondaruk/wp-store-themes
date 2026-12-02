# Architecture Decision Records

One file per significant decision: `NNNN-short-title.md`. Written by the `wp-architect` agent; a decision that belongs
to a human (hosting, paid plugins, legal, prices) is phrased as a question with a recommendation.

Statuses: Proposed -> Accepted -> (Superseded by NNNN). Never delete an ADR; supersede it.

## Template

```markdown
# ADR NNNN: <title>

- Status: Proposed | Accepted | Superseded by NNNN
- Date: <YYYY-MM-DD>
- Owner: <approver>

## Context
Facts and constraints; mark what is unverified.

## Options
At least two, with pros and cons (include "do nothing" or "no plugin").

## Decision
What we do and the rules that follow from it.

## Consequences
What gets easier, what gets harder, what to revisit and when.
```

## Decisions every new store needs early
- Hosting and environments (staging, backups, restore test)
- Languages and translating products (Polylang free vs the paid WooCommerce add-on)
- Structured content (Secure Custom Fields vs none vs native blocks)
- Custom database tables (only with a proven need)
- Delivery and payment integrations
- Headless or classic front end (default here: classic; headless adds a second stack and checkout/session complexity, revisit only for several front ends or very high traffic)
