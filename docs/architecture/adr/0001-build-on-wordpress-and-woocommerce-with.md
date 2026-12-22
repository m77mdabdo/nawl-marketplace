# ADR 0001: Build on WordPress and WooCommerce with our own marketplace plugin

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Nawl needs a catalogue, cart, checkout, accounts, taxes and an admin that staff already know, plus marketplace logic: vendors, order split, commission, ledger, payouts, chat. Off-the-shelf marketplace plugins (Dokan, WCFM, WC Vendors) cover part of this but bring their own data model, upsell modules and a large attack surface, and they would hide the engineering this portfolio project is meant to show.

## Decision

Use WordPress + WooCommerce for commerce basics and write all marketplace logic in one plugin, `nawl-core`, plus one block theme, `nawl-theme`. Extend WooCommerce only through hooks, filters and public APIs.

## Consequences

- Full control of money logic and data model; easier to test and to explain.
- More code to write and maintain (estimated 6 weeks for the backlog).
- WooCommerce updates can break integration points: CI runs against the latest WooCommerce, production pins a tested version.

## Alternatives considered

- Dokan or WCFM: faster start, less control, harder to audit.
- A custom Laravel app: more freedom, but loses WooCommerce checkout, tax and payment ecosystem and is not a WordPress portfolio piece.
