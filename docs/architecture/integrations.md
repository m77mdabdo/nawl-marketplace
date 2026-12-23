# Integrations

Every external service Nawl talks to, what it is for, what data leaves Nawl, what happens when it fails, and how it is tested. Failure states are drawn on the "Integration states" board of the design ([ui-screens.md](../ui-screens.md)). All secrets live in server environment variables, never in the database or the repository; every integration has a test (sandbox) mode switched from the admin "Payment gateway" screen or `wp-config.php`.

| # | Service | Purpose | Data sent | When it fails | Backlog |
|---|---|---|---|---|---|
| 1 | Payment gateway (Moyasar, Tap as fallback; ADR 0005) | mada, Apple Pay, Visa/Mastercard; refunds | Amount, currency, order reference, buyer email; card data never touches Nawl (hosted form) | Hide only the failed method; "Payment pending" screen while the webhook is late; duplicate charges refunded automatically | 15 |
| 2 | Buy now, pay later: **Tabby and Tamara** (ADR 0019) | Interest-free instalments, plan set by the provider | Order lines, amount, buyer phone and email | "Not approved this time" with the other provider and card methods; refunds go back through the provider | 37 |
| 3 | SMS provider (OTP) | Sign-in and bank-change codes | Phone number, code | Resend by WhatsApp or voice call; 5 sends per hour per number | 29 |
| 4 | WhatsApp Business API (through a provider) | Order, chat and payout notifications; OTP fallback | Phone number, approved template values | SMS fallback for important events; failures in the notification log | 20 |
| 5 | Email (SMTP or a transactional email service) | Receipts, weekly summary | Email address, message | WhatsApp and in-app carry the same message | 20 |
| 6 | National Address API (Saudi Post / SPL) | Fill and check the address from the short national address | Short address code | Accept the address typed by hand, check it later | 38 |
| 7 | ZATCA e-invoicing, Phase 2 (Fatoora) | Nawl's tax invoices for commission to families; families with a VAT number get their own invoice data | Invoice XML, VAT numbers | Invoice goes to a retry queue; payouts are not blocked | 39 |
| 8 | Couriers (families ship themselves; optional courier links later) | Tracking numbers | Tracking number | Courier refuses a parcel → repack and resend, deliver yourself, or cancel with a full refund; stale tracking → Nawl asks the family, steps in after 24 h | 8 |
| 9 | Object storage and image processing | Product photos, chat images, voice notes, dispute videos | Files (EXIF stripped, re-encoded) | Uploads retry; chat shows "not sent" with resend | 21 |
| 10 | Error tracking and uptime monitoring | Alerts on failures | Stack traces without personal data | — | 1 |
| 11 | Ad platforms: Meta, Snapchat, TikTok, Google (ads.md) | Measure campaigns: browser tags after consent, `purchase`, `sign_up_family`, `family_approved` from the server | After consent only: event name, event id, value, product ids, hashed phone or email | Events queued and retried by Action Scheduler; a platform outage never blocks checkout; admin shows event health | 44 |
| 12 | Consent manager (Nawl's own banner) | Statistics and Ads switches, off by default; consent stored with time and version | Nothing leaves Nawl; the choice is kept in a first-party cookie and, for signed-in users, on the account | If the banner fails to load, nothing optional loads (fails closed) | 44 |
| 13 | Hijri calendar (Umm al-Qura), computed on the server | Show Hijri dates next to Gregorian for Ramadan and Eid pre-orders | Nothing | A wrong table would show wrong Hijri dates; a test checks known dates | 46 |

## Rules for every integration

1. **Never trust the redirect.** Payment and instalment results are confirmed by a server-side fetch or a verified webhook (ADR 0005).
2. **Idempotent.** Every outbound call that creates something carries an idempotency key; every inbound webhook is stored once by its event id.
3. **Timeouts and retries.** 10-second timeout, retries with backoff through Action Scheduler, a dead-letter list in the admin log.
4. **A fallback for the buyer.** No external failure may lose a cart, an order or a payment; each has a drawn state.
5. **Least data.** Send only what the service needs; no ID numbers or IBANs leave Nawl except to the gateway for payouts.
6. **Owner and runbook.** Each integration has an owner and a "what to do when it is down" entry in the incident plan (Phase 6).

## Notes from the providers' documentation

- Moyasar's WooCommerce plugin lists card, Apple Pay, Samsung Pay and STC Pay as its methods, so instalments need a separate provider integration (row 2).
- Tabby requires its on-site messaging and official logos on product pages and checkout; the pre-order and checkout screens leave a place for it.
- Tamara and Tabby can be reached directly through their APIs or through partner gateways; both send the shopper away and back, so the server must confirm the result.
- The National Address API offers address search and validation for businesses.
- ZATCA's 25th wave brings taxpayers whose VAT-able revenue exceeded SAR 187,500 in 2022–2025 into Phase 2 integration by 1 February 2027. Nawl itself will fall into a later wave once its own revenue passes the threshold; families with a VAT number are responsible for their own invoices. Confirm with an accountant.

## Sources

- [Moyasar WooCommerce payment methods](https://docs.moyasar.com/ecommerce/woocommerce/methods)
- [Tabby through Amazon Payment Services](https://paymentservices.amazon.com/docs/payment-methods/BNPL/Tabby)
- [Tabby and Tamara integration routes](https://mecanik.dev/en/posts/tabby-tamara-integration/)
- [National Address APIs portal](https://api.address.gov.sa/)
- [ZATCA Wave 25 announcement](https://zatca.gov.sa/en/MediaCenter/News/Pages/Wave25-E-invoicing.aspx)
