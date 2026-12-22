# ADR 0007: One notification service with channels and a queue

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Orders, reviews, chat and payouts all need to tell people things across in-app, email and WhatsApp, with user preferences and retries.

## Decision

`NotificationService::send( event, user, data )` checks `notification_prefs`, writes the in-app row, and queues one Action Scheduler job per external channel with 3 retries and backoff. Templates per event and channel, transactional and marketing separated. WhatsApp through the Business Cloud API with pre-approved templates and opt-in.

## Consequences

- Checkout and status changes never wait on a provider.
- One place to audit what was sent and why.
- WhatsApp template approval adds lead time before launch.

## Alternatives considered

- Call `wp_mail()` and the WhatsApp API inline: simpler, fragile, no preferences.
