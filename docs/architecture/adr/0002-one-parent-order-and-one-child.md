# ADR 0002: One parent order and one child order per family

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

A buyer can buy from several families in one checkout, pays once, but each family ships and is paid separately.

## Decision

The buyer pays one parent WooCommerce order. After payment, a background job creates one child order per vendor (`parent_id` = parent, meta `_nawl_vendor_id`). All order access goes through `wc_get_order()` / `wc_get_orders()` and the plugin declares HPOS compatibility.

## Consequences

- Each family sees only its own order, status and buyer data.
- Refunds and cancellations can be partial per family.
- The split must be idempotent: running the job twice creates no duplicates (unique key on parent + vendor).

## Alternatives considered

- Separate checkouts per family: worse buyer experience.
- One order with per-line vendor meta: simpler but every vendor query needs line-level filtering and leaks other vendors' lines.
