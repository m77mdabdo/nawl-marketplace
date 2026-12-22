# ADR 0006: Chat by REST polling first, push later

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Buyers and families need to message about products and orders. WordPress hosting does not run a WebSocket server, and launch volume is small.

## Decision

REST endpoints under `nawl/v1/conversations`. The open thread polls `GET …/messages?after=<id>` every 10 s, the inbox every 60 s; the poll answers from a Redis counter first and returns 204 when nothing changed. New-message notifications go through the notification service.

## Consequences

- Works on any PHP host, simple to secure and test.
- Up to 10 s delay; acceptable for marketplace chat.
- Above about 1,000 concurrent open chats, add a push channel (managed WebSocket or SSE service) behind the same API.

## Alternatives considered

- WebSockets from day one: extra server and auth layer.
- WhatsApp deep links instead of chat: no masking, no evidence for disputes, takes buyers off the platform.
