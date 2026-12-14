# Spec 0020: Quantity stepper

- Status: Implemented
- Owner (approver): project owner
- Date: 2026-12-14
- Approved: 2026-12-14 by the project owner (recommendations in the open questions accepted)
- Related: spec 0016 (sticky bar: reads the same quantity field), spec 0019 (shipping progress: a quantity change refreshes
  the cart form)

## Context
On the product page and in the cart the quantity is a bare number field. On a phone the keypad covers half the screen
to change 1 to 2, and the field is narrow with tiny native spin arrows (about 15 px) that fail the 44 px target rule.
Buyers of accessories often take several units. WooCommerce's block cart already has minus and plus buttons; the
classic product and cart templates do not, and the Frame product page uses the classic field. Unverified: how each
theme styles `input.qty` today (the work of slice 1).

## Goal
Every quantity field on the product page and in the classic cart gets visible minus and plus buttons of at least
44 px that respect the field's minimum, maximum and step, on all six themes; without the script the field still works
as a plain number input.

## Non-goals
Replacing the block cart's own stepper, quantity discounts, changing limits (they come from WooCommerce), a quantity
field on catalog cards.

## Scenarios
- A visitor taps "+" on a product page and the quantity goes from 1 to 2; "−" at the minimum does nothing.
- A product with stock 3 stops at 3; the "+" button is disabled there.
- In the cart the visitor taps "+", the quantity changes and the "Update cart" button becomes active (as with typing).
- With JavaScript off, the field is the plain number input.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0020-AC1 | Given a product page, when "+" is pressed, then the quantity rises by the field's step and the field fires its change event | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC2 | Given the quantity at its minimum, when "−" is pressed, then the value stays and "−" is disabled | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC3 | Given a product with limited stock, when the quantity reaches the maximum, then "+" is disabled and the value never exceeds it | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC4 | Given the cart page, when "+" or "−" changes a line, then "Update cart" becomes enabled and updating the cart applies the new quantity | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC5 | Given the sticky bar (spec 0016), when the quantity changes, then the bar adds that quantity | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC6 | Given any theme, when the controls are scanned with axe, then there are zero serious or critical violations; each button has an accessible name ("Decrease quantity", "Increase quantity") and the group is labelled | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC7 | Given any theme, when the buttons are measured, then each is at least 44 by 44 px, also at 390 px with no horizontal scroll | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC8 | Given JavaScript is off, when the product page loads, then the number field works and no stray button markup shows | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC9 | Given the feature, when a page loads, then the script is local and deferred, and no external request or cookie is added | `tests/e2e/quantity-stepper.spec.js` |
| S0020-AC10 | Given the Ukrainian locale, when the controls are read, then their names are Ukrainian | `tests/e2e/quantity-stepper.spec.js` |

## Design and behaviour
- The buttons are created by the script around the existing `input.qty`; the input stays the source of truth, so
  WooCommerce, the sticky bar and form submission read it unchanged. Buttons are `type="button"` with `aria-label`,
  inside a `role="group"` labelled by the field's own label.
- Step, `min` and `max` come from the input's attributes; an empty `max` means no upper limit; invalid values are
  clamped on change.
- Each theme gets the buttons styled with its tokens (border, radius, focus ring, Volt dark colours).
- Hidden quantity fields (sold individually products) get no buttons.

## Data, hooks and interfaces
- Plugin `store-kit`, class `QuantityStepper`, opt-in `add_theme_support( 'storekit-quantity' )`; script
  `assets/js/quantity-stepper.js` loaded only on product and cart pages (the Lighthouse lesson of spec 0019).
- Frame: its product page uses the classic field, so the same script applies; its cart is the block cart and already
  has a stepper, so the script skips it.

## Security and privacy
No data stored or sent. The script only changes the value of a field the visitor already controls; the server still
validates quantities.

## Languages
English source strings ("Decrease quantity", "Increase quantity"); Ukrainian in the `store-kit` `.po`/`.mo`. The strings
reach the script through an inline JSON object.

## Performance
About 1 KB of script, deferred, only where a quantity field exists.

## Risks and open questions
1. Cart refresh. WooCommerce replaces the cart form after an update, so the script must bind again (delegated
   listeners). Recommendation: one delegated listener on `document`.
2. Themes that already style `input.qty`. Recommendation: reset those rules in slice 1 per theme rather than layering.
3. Frame product page. Recommendation: confirm in slice 3 that the add-to-cart block renders `input.qty`; if it does
   not, record the gap in `docs/comparison-classic-vs-block.md`.

## Slices
1. Spec approved; `QuantityStepper` class and script, Pure styling, AC1 to AC5 on Pure.
2. Volt, Folio, Mart, Norm styling and checks (AC6, AC7).
3. Frame, Ukrainian strings, no-JS and request checks (AC8 to AC10), gallery refresh.

## Change log
- 2026-12-14: drafted.
- 2026-12-14: approved by the owner with the three recommendations.
- 2026-12-14: implemented in three slices. Open question 3 answered: the Frame product page renders the classic `input.qty`, so the same script and styling apply; its block cart keeps WooCommerce's own stepper and the script skips it (AC4 is skipped there).
