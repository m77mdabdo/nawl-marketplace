# ADR 0004: Money is collected and paid out by a licensed gateway; our ledger is the record

- **Status:** Proposed: confirm during gateway onboarding
- **Date:** 2026-12-22

Options and the questions to settle it: [decisions-needed.md](../../decisions-needed.md).

## Context

Holding buyers' money and paying families ourselves may be a regulated payment activity. Moyasar offers a platform product: sub-merchant onboarding, split payments at checkout and payouts to banks. Other gateways have similar products.

## Decision

For a real launch, use the gateway's platform features: each approved family becomes a sub-merchant, or payouts go through the gateway's payout API. Nawl's ledger stays the source of truth for balances, holds and commission, and is reconciled daily against gateway settlement reports. For the portfolio demo, payouts are recorded manually in sandbox.

## Consequences

- The licensed provider moves the money; Nawl calculates and instructs.
- Family onboarding gains a gateway KYC step (fits the 48-hour review).
- Reconciliation job and mismatch alerts are needed.

## Alternatives considered

- Collect into Nawl's bank account and transfer manually: simplest, but regulatory risk and manual errors.
- Pure split at checkout with no hold: families are paid before delivery, which removes buyer protection.
