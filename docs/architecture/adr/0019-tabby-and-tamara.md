# ADR 0019: Offer both Tabby and Tamara in Saudi Arabia

- **Status:** Accepted (replaces "one BNPL provider" in ADR 0016)
- **Date:** 2026-12-22

## Decision

The Saudi install offers **both** Tabby and Tamara as payment methods next to mada, Apple Pay and cards. Each is integrated directly through its own API (or through a gateway that carries it, if the gateway contract makes that cheaper), behind the same `PaymentProvider` interface as the card gateway (ADR 0005).

- Checkout shows both; the provider decides approval and the plan. If one declines, the other and the card methods are offered.
- Product pages show both providers' on-site messaging (Tabby requires its messaging and official logos on product and checkout pages).
- An order is marked paid only after a server-side status check or a verified webhook (`/webhooks/tabby`, `/webhooks/tamara`); the redirect proves nothing.
- Refunds and cancellations go back through the same provider; the buyer is told the timing is the provider's.
- Admin can switch each one on or off and run each in test mode.

## Consequences

- `Country` configuration: `payment.methods` adds `tabby` and `tamara` for SA.
- API: `POST /checkout/instalments/{provider}` and two more webhook providers.
- Backlog task 37 covers both providers (larger: two integrations, two reconciliation reports).
- Commission (ADR 0017) is unchanged: the family's share is the same whichever way the buyer pays; provider fees are Nawl's cost.
