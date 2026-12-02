# Spec NNNN: <title>

- Status: Draft | Approved | Implemented | Superseded by NNNN
- Owner (approver): <name or role>
- Date: <YYYY-MM-DD>
- Related: <ADR, Figma node, other specs, issues>

## Context
Why this is needed, for whom, what exists today. Facts only; mark anything unverified.

## Goal
One or two sentences: the outcome when this is done.

## Non-goals
What this spec deliberately does not cover.

## Scenarios
Short user stories or flows (visitor, customer, editor, admin).

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S<NNNN>-AC1 | Given ..., when ..., then ... | `tests/...` or `manual: <reason>` |

## Design and behaviour
Screens (Figma node ids), states (empty, error, loading), responsive rules, accessibility needs.

## Data, hooks and interfaces
Options, meta, taxonomies, tables, REST/AJAX endpoints, filters/actions, custom fields. Which side owns them:
plugin (logic) or theme (presentation).

## Security and privacy
Capabilities, nonces, input validation, output escaping, personal data stored or sent.

## Languages
Source strings (English), translations per language, what changes on the second language URL.

## Performance
Queries, assets, caching, anything measured.

## Risks and open questions
Decisions the owner must make; each with a recommendation.

## Slices
Ordered, one commit each: what lands in each.

## Change log
- <date>: <what changed and why>
