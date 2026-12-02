# Specifications (spec-driven development)

A spec is the agreed description of **what a feature must do**, written before the code and kept true afterwards.
The code and tests are checked against it; the spec is not an afterthought. Design (Figma), ADRs, specs, tests and
code form one chain:

```
decision (ADR) -> spec (docs/specs) -> tests (tests/) -> code -> check (CI) -> release
```

## Rules
1. **No feature without a spec** (a bug fix or a one-line change needs none). A spec is small: one feature slice.
2. **A human approves the spec** before implementation: goals, non-goals, prices, legal text, integrations and
   anything that touches money or personal data are not invented by an agent.
3. **Acceptance criteria are testable.** Each has an ID `S<spec>-AC<n>` (for example `S0001-AC2`), written as
   Given/When/Then, and names what verifies it.
4. **Tests carry the ID** in their name or a comment, so a criterion can be traced to a test and back.
5. **Code and spec change together**: if behaviour changes, the spec is updated in the same commit. A mismatch is a bug in one of them.
6. **Status lifecycle:** `Draft` -> `Approved` -> `Implemented` -> (`Superseded by NNNN`). Never delete a spec; supersede it.
7. `scripts/check-specs.sh` (run in CI) enforces that every criterion of an `Implemented` spec is referenced by a test
   or explicitly marked `manual: <reason>`.

## How to write one
1. Copy `TEMPLATE.md` to `docs/specs/NNNN-short-slug.md` (next free number).
2. Fill it with the `wp-architect` agent; unknowns go to "Open questions" for the owner.
3. Set `Status: Approved` only after the owner agrees.
4. Implement through the `wp-feature-flow` skill: tests first (with the criterion IDs), then code, then flip to `Implemented`.

## Index

| Spec | Title | Status |
|---|---|---|
| [0001](0001-theme-pure.md) | Theme "Pure" (clean minimal), all pages | Approved |
