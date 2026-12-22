# ADR 0012: Arabic first, right to left, with country settings for numbers

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Nawl is designed in Arabic first; some countries prefer Eastern Arabic digits (١٢٣), others Western (123); English comes later.

## Decision

All CSS uses logical properties; layouts are designed RTL and mirrored for LTR. Every string goes through `__()` with text domain `nawl`. Digit style, date format and currency symbol come from the country configuration; prices are formatted in one helper.

## Consequences

- English is a translation, not a redesign.
- Every screen must be tested in RTL and LTR before release.

## Alternatives considered

- Hard-coded Arabic strings and physical CSS: faster now, rework later.
