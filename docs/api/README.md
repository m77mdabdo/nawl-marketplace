# Nawl REST API

[openapi.yaml](openapi.yaml) describes every `nawl/v1` route (OpenAPI 3.1, validated with `openapi-spec-validator`): 35 paths for auth, account and privacy, catalogue, vendor onboarding, vendor store and money, disputes, chat, notifications, admin and payment webhooks.

Conventions:

- Base URL: `/wp-json/nawl/v1`. Products, cart and checkout use WooCommerce's own REST and Store APIs.
- Auth: WordPress logged-in cookie plus the `wp_rest` nonce in `X-WP-Nonce`. Webhooks authenticate per provider (ADR 0005).
- Money is always `{ "amount_minor": 9500, "currency": "SAR" }` (ADR 0003).
- Errors use the WordPress REST shape `{ code, message, data.status }`; messages are Arabic and safe to show.
- "Not found" and "not yours" return the same 404 so object ids cannot be probed.
- Lists are paginated with `page` and `per_page` (max 50).
- Payout requests need an `Idempotency-Key` header.

View it with any OpenAPI viewer, for example `npx @redocly/cli preview-docs docs/api/openapi.yaml`.
