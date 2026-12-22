# ADR 0008: Storefront as a block theme with the Interactivity API

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

The storefront must be fast on phones (performance-budget.md) and editable by staff.

## Decision

`nawl-theme` is a block theme; dynamic parts are `nawl/*` blocks rendered in PHP with small Interactivity API view scripts. No React SPA and no jQuery on the front end. The vendor dashboard uses the same approach with REST calls.

## Consequences

- Server-rendered HTML, good LCP, page cache works.
- Complex dashboard widgets take more care than in React.

## Alternatives considered

- Headless Next.js front end: great UX, doubles the stack and hosting for a portfolio project.
