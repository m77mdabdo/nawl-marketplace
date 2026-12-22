# ADR 0011: One install per country from one codebase

- **Status:** Accepted (implementation after the Saudi launch)
- **Date:** 2026-12-22

## Context

Nawl targets the Arab world. Countries differ in currency, VAT, payment methods, data-protection law, e-invoicing and cities. Families ship locally; cross-border shipping is out of scope.

## Decision

Each country runs its own WordPress install and database (e.g. `sa.nawl…`, `ae.nawl…`) from the same `nawl-core` and `nawl-theme` releases. Country differences live in a `Country` configuration (see multi-country.md), never in `if ( 'SA' === … )` branches. A shared brand and a country picker link the sites.

## Consequences

- Data stays in each country's hosting region; tax and invoices stay simple.
- A family who wants to sell in two countries registers twice.
- Releases are rolled out country by country through the same CI.

## Alternatives considered

- One site with multi-currency: one database across jurisdictions, mixed taxes, harder compliance.
- WordPress multisite: shared database and users; possible later if data rules allow.
