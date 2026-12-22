# ADR 0009: Marketplace data in custom tables

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Vendors, documents, commissions, ledger, payouts, shipping rates, conversations, messages, notifications and webhook events are queried by vendor, status and time. Post meta is slow for that and has no constraints.

## Decision

Custom tables prefixed `{prefix}nawl_`, created with `dbDelta()`, versioned by `nawl_db_version`, with the indexes listed in performance-budget.md. WooCommerce keeps owning products, orders and customers.

## Consequences

- Real indexes and unique constraints (idempotency, one store per user).
- Need our own migrations, exporters and erasers for privacy requests.

## Alternatives considered

- Custom post types + meta: free admin UI, poor performance and integrity.
