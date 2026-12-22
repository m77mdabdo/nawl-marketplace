# ADR 0005: A payment provider interface; webhooks are signals, never proof

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Gateways differ in how they authenticate webhooks. Moyasar sends a shared secret token in the JSON body; other gateways sign with an HMAC header. A body-carried token can leak through logs or misconfiguration.

## Decision

Define `PaymentProvider` with `createPayment`, `fetchPayment`, `refund` and `verifyWebhook`. Start with Moyasar (mada, Apple Pay, cards), keep Tap as the second implementation. On every webhook: verify per provider, store the event once (unique provider + event id), answer 200 fast, then fetch the payment from the provider API and mark the order paid only if status, amount, currency and reference match.

## Consequences

- A leaked webhook token cannot mark an order paid.
- One extra API call per payment event.
- Adding a country's local gateway is one new class (ADR 0011).

## Alternatives considered

- Trust the webhook body: fewer calls, unsafe.
- Poll the gateway only: slower confirmation, more load.
