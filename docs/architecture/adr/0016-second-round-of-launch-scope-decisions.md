# ADR 0016: Second round of launch scope decisions

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

The 100-business walkthrough ([simulated-test-100.md](../../simulated-test-100.md)) ranked the remaining gaps, and the 1,000-business run added integration failures. This ADR settles each one so the build has no open scope questions except the commission rate and food-safety documents.

## Decision

| Topic | Decision | Screen |
|---|---|---|
| Sold-out products | "Tell me when it's back" by WhatsApp or in-app; first two hours of new stock go to people on the list | ProductSoldOut |
| Voice notes | Allowed in chat, up to 60 seconds, re-encoded and stored privately; an automatic transcript is shown and scanned by the same masking rules as text | Chat, VChat |
| Seasonal pre-orders | A product can take orders until a date, ship from a date, with a total cap; late shipping lets the buyer cancel with a full refund | ProductPreorder, VProduct |
| Repeat orders | A reminder every week, two weeks or month that the buyer confirms with one tap; **no stored-card automatic charges** at launch | RepeatOrder |
| Quantity prices | Price tiers inside product options (for example 10+ and 50+) | VProduct, ProductPreorder |
| Pickup | Optional pickup point per family; buyers see the district only, the exact place after payment; families are told to use a public spot if they prefer | Checkout, VSettings |
| Heavy items | Shipping surcharge by size (small, medium, large) per product | VSettings |
| Instalments | One BNPL provider at launch (Tabby or Tamara), chosen with the gateway contract | Checkout, APayments |
| Cash on delivery | **Not offered**: prepayment is what makes the Nawl Guarantee work | Checkout |
| Language | Arabic only at launch; English after launch (closes sitemap question 1) | — |
| Guest checkout | No password needed: the phone OTP at checkout creates the account (closes sitemap question 2) | Login |
| Launch cities | Riyadh, Jeddah, Dammam and Khobar, Buraidah; others join a waiting list (closes sitemap question 3) | Register, ATaxonomy |
| Coupons | Families create their own codes from their share; Nawl-wide campaigns are paid by Nawl (closes sitemap question 4) | VCoupons, Cart |
| Bulk products | Excel template upload with row-by-row errors; valid rows become drafts for review | VBulk |
| Dispute evidence | Photo or a video up to 30 seconds | ReportProblem |
| Courier refuses a parcel | Family chooses: repack and resend, deliver in person (same city), or cancel with a full refund | IntegrationStates |
| E-invoice not cleared | Retry queue in the admin log; payouts continue | IntegrationStates |
| Out of scope at launch | Home services and bookings, digital downloads, licensed cosmetics, stores in two cities, buyers outside the country | — |

## Consequences

- New tables: `{prefix}nawl_stock_alerts`, `{prefix}nawl_coupons`, `{prefix}nawl_repeat_reminders`; new product fields `preorder_until`, `ships_from`, `preorder_cap`, `size_class`, price tiers in option meta; vendor fields for the pickup point.
- New API paths in `docs/api/openapi.yaml` (stock alerts, coupons, cart coupon, product import, repeat reminders).
- Backlog tasks 37–41 (P1–P2).
- Threat model rows C6, C7 and H9.

## Still open

- ~~Commission rate~~ (decided in ADR 0017: 15%).
- Which food-safety document is required from families selling food (needs the municipal and SFDA rules checked).
