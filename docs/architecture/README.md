# Architecture (Phase 5)

| Document | What it answers |
|---|---|
| [threat-model.md](threat-model.md) | What can be attacked, how badly, and what stops it: STRIDE per component, including chat and payment webhooks |
| [performance-budget.md](performance-budget.md) | How fast pages, APIs and jobs must be, page weight, query limits, indexes, and how CI enforces them |
| [multi-country.md](multi-country.md) | How Nawl grows past Saudi Arabia: what differs per country and the `Country` configuration |
| [integrations.md](integrations.md) | Every external service: purpose, data sent, failure behaviour, backlog task, sources |
| [adr/](adr/README.md) | 13 architecture decision records; 2 still proposed (payouts through a licensed gateway, Saudi hosting provider) |

What Phase 5 changed in the earlier design:

- Money moves from `DECIMAL(12,2)` SAR to integer minor units plus a currency code (ADR 0003).
- Payment webhooks are verified per provider and never trusted for money; the payment is always fetched from the gateway (ADR 0005). Moyasar sends a shared secret token in the body rather than an HMAC header.
- Payouts should go through the gateway's platform and payout features for a real launch (ADR 0004, proposed).
- Production hosting in a Saudi region (ADR 0010, proposed), because of the PDPL and SDAIA's October 2026 draft storage-in-Kingdom rule.
