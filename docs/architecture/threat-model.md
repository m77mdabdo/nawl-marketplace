# Threat model

Phase 5. Method: STRIDE per component, ranked by impact × likelihood, each threat with its mitigation and the test that proves it. Applies to the design in [system-design.md](../system-design.md) and the screens in [ui-screens.md](../ui-screens.md).

Legend: **H / M / L** = high, medium, low. A mitigation marked **(task N)** maps to the backlog task in system-design.md.

## Assets

| Asset | Why it matters |
|---|---|
| Buyer and vendor money: ledger, balances, payouts | Direct financial loss; trust in the whole marketplace |
| Payment state of orders | A fake "paid" ships goods for free |
| Vendor identity documents and bank details (IBAN) | Highly sensitive personal data under PDPL |
| Buyer personal data: name, phone, address, order history | PDPL; harassment risk if leaked to the wrong vendor |
| Chat messages and images | Private conversations; evidence in disputes |
| Admin and moderator accounts | Full control of money and data |
| Secrets: gateway keys, webhook tokens, WhatsApp token, DB password | Lead to all of the above |

## Data flow and trust boundaries

```mermaid
flowchart LR
  subgraph Internet["Untrusted: internet"]
    B[Buyer browser / app]
    V[Vendor phone]
    PG[Payment gateway]
    WA[WhatsApp Cloud API]
  end
  subgraph Edge["Boundary 1: TLS, WAF, rate limits"]
    N[Nginx]
  end
  subgraph App["Boundary 2: WordPress + nawl-core"]
    REST[REST nawl/v1]
    WH[Webhook receiver]
    AS[Action Scheduler jobs]
    ADM[wp-admin]
  end
  subgraph Data["Boundary 3: data stores"]
    DB[(MySQL)]
    R[(Redis)]
    PRIV[(nawl-private uploads)]
  end
  B --> N --> REST
  V --> N
  PG -- webhook --> N --> WH
  WH --> AS
  AS -- fetch payment --> PG
  AS -- send --> WA
  REST --> DB
  REST --> PRIV
  ADM --> DB
  AS --> DB
  REST --> R
```

Every arrow that crosses a boundary is validated on the receiving side. Nothing from the internet is trusted until it is authenticated, authorized for that exact object, and validated.

## Threats by component

### 1. Accounts and sign-in (OTP, password, sessions)

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| A1 | Spoofing | OTP brute force on a phone number | H | Code expires in 5 min, 5 tries per code, 5 sends per number per hour **and 10 per day**, 15 wrong tries in 24 h lock the number for 24 h, per-IP limit; lock and alert on spikes. With 4 digits and no daily cap, an attacker could make about 600 guesses a day (6% of the 10,000 codes); 6 digits are recommended (owner decision, review-2.md) | Integration test: 6th try rejected, new code needed |
| A2 | Spoofing | SMS/WhatsApp pumping (attacker triggers paid OTP messages to premium numbers) | M | Send OTP only to allowed country codes (+966 at launch), CAPTCHA after 3 sends per IP, daily cost alarm | Unit test on country allow-list |
| A3 | Spoofing | Account enumeration from login or reset messages | L | Same message whether the number exists or not | Snapshot test of responses |
| A4 | Elevation | Session theft via XSS | H | All output escaped, CSP header (`default-src 'self'` + only the third-party domains in performance budget 2a; ad domains only on storefront pages), `HttpOnly` + `Secure` + `SameSite=Lax` cookies | PHPCS escaping sniffs; CSP checked in E2E |
| A5 | Elevation | Admin takeover | H | 2FA required for administrator, shop manager and moderator roles; admin on a separate URL allow-list optional; login attempt limit | Manual check in final checklist |

### 2. Vendor onboarding and documents

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| V1 | Info disclosure | Direct URL to an ID or freelance document | H | Stored outside the web root (`nawl-private`), served only through an authenticated PHP endpoint for the owner and the reviewer role, random names, `Content-Disposition: attachment` | Request as buyer and as another vendor → 403 |
| V2 | Tampering | Malicious upload (PHP disguised as image, SVG with script, PDF with JS) | H | Allow-list jpg, png, webp, pdf; `wp_check_filetype_and_ext()`; re-encode images; reject SVG; max 10 MB; never executed | Upload fixtures for each bad type → rejected |
| V3 | Spoofing | Fake family with stolen ID | M | Human review within 48 h, name on ID = name on IBAN, one store per ID number (hashed), report button on store | Unit test: duplicate ID hash blocked |
| V4 | Repudiation | Reviewer approves without trace | M | Every decision in the audit log with user, time, reason | Test: decision writes audit row |
| V5 | Info disclosure | Documents kept forever | M | Delete documents 90 days after approval or rejection, keep only the decision and a hash (retention setting) | Scheduled job test |
| V6 | Spoofing / fraud | Payout account in a "relative's" name used to launder money or take over a store | H | First-degree relatives only, family-record proof, manual check before the first payout, 72-hour hold on any change, alert to the owner's phone (ADR 0015) | Integration test: relative account without approved proof → payouts blocked |
| V7 | Elevation | A helper account withdraws money or changes the bank account | H | Helper role has no wallet, payout or bank capabilities; owner-only capability checks on those routes; every helper action logged with the helper's id | Capability tests per route |
| V8 | Spoofing | Forged or expired health certificate or food licence for a family that sells food | H | Number and expiry typed by the family and checked by a reviewer against the issuing portal (Balady in Saudi Arabia); food products hidden the day a document expires; a reminder 30 days before; every check logged (ADR 0018) | Test: expired document hides food products; review decision logged |

### 3. Products and content

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| P1 | Elevation (IDOR) | Vendor edits or deletes another vendor's product via REST | H | `permission_callback` checks capability **and** `post_author`/vendor owner on every write **(task 4)** | Integration test with two vendors |
| P2 | Tampering | Stored XSS in product title/description shown to buyers | H | `wp_kses_post()` on save, escaping on output, products go through moderation before first publish | Payload fixtures rendered → no script |
| P3 | Tampering | Banned items (medicines, alcohol, counterfeit) | M | Category allow-list, keyword flags for moderation, report button | Moderation queue test |
| P4 | Tampering | Food label (ingredients, allergens, dates) left empty or changed after review | M | Food products cannot be published without label fields; a change to them sends the product back to review | Test: publish blocked without label; edit triggers review |

### 4. Cart, checkout and payments

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| C1 | Tampering | Price or shipping fee changed on the client | H | Server recalculates every total from DB; client values ignored | E2E: tampered request → server total |
| C2 | Tampering | Amount paid differs from order total (partial payment marked paid) | H | Before marking paid, fetch the payment from the gateway API and compare **amount, currency, status and order reference** | Unit test with mismatching amount |
| C3 | Spoofing | Fake "payment succeeded" redirect (buyer edits callback URL) | H | The redirect never marks an order paid; only a verified webhook or a server-side fetch does | E2E: hit callback with fake id → order stays pending |
| C4 | Info disclosure | Card data on our server | H | Card entry only in the gateway's hosted form or SDK; we store the gateway payment id only (keeps PCI scope minimal) | Code review rule; no card fields in DB schema |
| C5 | Denial | Card testing (bots try stolen cards) | M | Rate limit checkout per IP and per account, gateway's 3-D Secure, CAPTCHA after failures | Load test with failures |
| C6 | Tampering / abuse | Coupon guessing, stacking or reuse beyond its limit | M | One code per cart, server-side limits and expiry, rate limit on `/cart/coupon`, codes at least 3 characters with per-account use count | Tests: stacked, expired, over-limit codes refused |
| C7 | Info disclosure | Pickup point reveals a family's home address | M | Buyers see the district before payment; exact place sent in chat after payment; families told to choose a public spot; address never in search results | Test: unpaid buyer cannot read the pickup location |
| C8 | Tampering | Instalment (Tabby or Tamara) payment marked paid from the browser redirect, or a refund sent twice | H | Order paid only after the server fetches the payment from the provider and its amount and currency match; capture and refund calls carry an idempotency key; partial refunds use the same ledger rules (ADR 0019) | Integration test with provider sandbox replies; replayed refund rejected |

### 5. Inbound payment webhooks

The gateways do not sign webhooks the same way. Moyasar puts a **shared secret token inside the JSON body** (set in its dashboard), not an HMAC header, so a leaked token lets anyone post a valid-looking event. The design therefore never trusts the event body for money: it uses the event only as a signal to fetch the payment from the gateway API.

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| W1 | Spoofing | Forged webhook marks an order paid | H | Per-provider verifier: Moyasar → constant-time compare of `secret_token`; Tap → HMAC of its `hashstring` header. Then **always** fetch the payment by id from the gateway API and use only that result **(task 22)** | Unit: wrong token → 401; right token but API says failed → order not paid |
| W2 | Tampering | Replay of an old valid event | M | Unique `(provider, event_id)` in `nawl_webhook_events`; event older than 5 min is still fetched, never trusted | Unit: same event twice → processed once |
| W3 | Denial | Flood of webhook requests | M | Nginx rate limit on the route, body size limit 64 KB, answer 200 fast and process in a job | k6 test 50 req/s |
| W4 | Repudiation | No record of what the gateway sent | M | Store raw body (minus secret), headers, verification result and processing result for 90 days | Log viewer in admin (screen designed) |
| W5 | Info disclosure | Webhook secret in logs or repo | H | Secret only in environment; masked before the body is logged; rotation procedure documented | Grep check in CI for key patterns |
| W6 | Spoofing | Forged Tabby or Tamara notification | H | Treated like W1: the notification only triggers a server fetch of the payment; Tamara's notification token is verified; unknown payment ids ignored and logged | Test: forged body with a valid order id does not change the order |

### 6. Order split, ledger and payouts

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| L1 | Tampering | Double payout, or a wrong balance, from parallel ledger writes | H | Every ledger write (payout, sale, refund, adjustment) goes through one `Ledger::append()` inside a transaction with `SELECT … FOR UPDATE` on the vendor row **(tasks 10, 13)** | Parallel-request test |
| L2 | Tampering | Rounding errors leak money | M | Integer minor units, one rounding rule, nightly ledger integrity job | Property test on random carts |
| L3 | Elevation | Vendor changes IBAN then requests payout (account takeover cash-out) | H | IBAN change requires OTP, holds payouts 72 h and notifies the old contact | Test: payout blocked during hold |
| L4 | Repudiation | Admin edits a balance silently | H | Ledger is append-only; corrections are new rows with reason and admin id; no UPDATE on ledger rows | DB test: UPDATE refused by repository |
| L5 | Elevation | A family marks its own order completed to release the money before the buyer receives it | H | The family API accepts `shipped` only; completion comes from the buyer's "I received it" or the 5-day timer; disputes put a hold in `ledger_holds` | Test: PATCH with `completed` returns 400; money stays held |

### 7. Buyer–vendor chat

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| H1 | Elevation (IDOR) | Read another conversation by changing `conversation_id` | H | Every read/write checks the user is a participant; moderators only with an open report or dispute, and each access is logged **(task 21)** | Integration test: third user → 403 |
| H2 | Info disclosure | Off-platform payment fraud ("transfer to my number") | H | Mask phone numbers, emails, IBANs and links until an order exists; warn the buyer; report button; repeat offenders suspended | Unit tests on masking patterns (Arabic and Latin digits) |
| H3 | Tampering | Stored XSS in messages | H | Plain text only; escape on output; no HTML or markdown | Payload fixtures |
| H4 | Info disclosure | EXIF location in shared photos | M | Re-encode images, strip metadata, private storage, signed short-lived URLs | Test file with GPS EXIF → stripped |
| H5 | Denial / abuse | Spam or harassment | M | 20 messages per minute per user, block user, report, new accounts limited until first order | Rate-limit test |
| H6 | Info disclosure | Messages kept forever | L | Retention 24 months, then deleted; export with account data | Scheduled job test |
| H7 | Tampering | Buyer changes the price or reuses an expired offer when accepting a custom order | H | Accept takes only the offer id; server re-reads price, buyer, status and expiry under a row lock; idempotency key; the private product is stock 1 and purchasable only by that buyer (ADR 0014) | Integration tests: tampered body, expired offer, second accept, other buyer → refused |
| H8 | Spoofing | Family sends a fake "offer" as plain text with a payment link | M | Only `offer` messages render as an offer card with the Pay button; links stay masked; "offers are paid only from the card" note in chat | Masking fixtures; UI test that text never renders as a card |
| H9 | Info disclosure | Voice notes bypass the number and link masking | M | Automatic transcript scanned by the same masking rules; repeated hits flag the conversation for review; 60-second limit; audio re-encoded | Fixture: spoken phone number → flagged |

### 8. Notifications (in-app, email, WhatsApp)

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| N1 | Info disclosure | Sensitive data in WhatsApp/email text | M | Templates contain order number and status only, no address or amounts beyond total | Template review |
| N2 | Spoofing | Phishing that imitates Nawl messages | M | Messages never contain login links with tokens; links go to the app; WhatsApp Business verified sender | Copy review |
| N3 | Denial | Failed provider blocks the checkout | M | Notifications are queued jobs with 3 retries; checkout never waits on them | Test with provider down |
| N4 | Repudiation | Marketing sent without consent | M | Marketing toggles default off; consent stored with time; transactional and marketing separated | Settings test |
| N5 | Info disclosure | Personal data sent to ad platforms (pixels or server events) | H | Nothing loads or is sent before "Ads" consent; server events carry only hashed phone or email (SHA-256), order value and event id; no names, addresses, chat or family data; ad tags absent from payment, account, dashboard and admin pages (ads.md, performance budget 2a) | E2E: no request to ad domains before consent; payload snapshot test |
| N6 | Denial / abuse | Stock alerts and repeat reminders used to spam a phone number | M | Alerts only for signed-in buyers, one per product, at most 3 alert messages a day per buyer, stop link in every message; reminders never charge (ADR 0016) | Test: limits enforced; unsubscribe stops messages |

### 9. Admin, REST API and platform

| # | STRIDE | Threat | Risk | Mitigation | Test |
|---|---|---|---|---|---|
| R1 | Elevation | Missing permission check on a REST route | H | No `__return_true` except public reads; a test that lists all `nawl/v1` routes and fails if any write route lacks a capability check | Route audit test in CI |
| R2 | Tampering | CSRF on admin and dashboard forms | M | Nonces everywhere (`wp_rest`, `check_admin_referer`) | PHPCS + integration |
| R3 | Info disclosure | Debug output or stack traces in production | M | `WP_DEBUG` false, `display_errors` off, generic error pages (designed) | Deploy checklist |
| R4 | Supply chain | Vulnerable third-party plugin | H | Minimal plugins (WooCommerce, Redis cache, 2FA), weekly update window, vulnerability feed check | Final checklist |
| R5 | Denial | Bot traffic on search and category pages | M | Page cache for anonymous pages, rate limit on search REST, WAF rules | Load test |
| R6 | Info disclosure | Backups leaked | H | Encrypted backups, stored in-Kingdom (see multi-country.md), restore tested monthly | Restore drill |
| R7 | Info disclosure | Private pages or personal data indexed by search engines | M | `noindex` on account, cart, checkout, chat, dashboard, admin and search with filters; no personal data in URLs; sitemap lists only public products, families, categories and city pages (seo.md) | `scripts/check_seo.py`; crawl of staging finds no private URL |

## Compliance notes (Saudi Arabia)

- The PDPL applies to processing of personal data of people in Saudi Arabia. When a breach may cause harm, the controller must notify SDAIA within 72 hours of becoming aware of it, and tell affected people without undue delay. The incident runbook (Phase 6 checklist) must make that deadline possible: who decides, who files, what evidence is kept.
- SDAIA opened a consultation in October 2026 on draft amendments that would widen breach reporting and add a storage-in-Kingdom rule. Hosting is chosen so that rule would already be met (ADR 0010).
- This document is engineering guidance, not legal advice. Confirm obligations with a legal advisor before a real launch.

## Top 10 to build first

1. Server-side payment fetch before marking paid (C2, C3, W1).
2. Ownership checks on every REST write + route audit test (P1, H1, R1).
3. Payout transaction with row lock and IBAN-change hold (L1, L3).
4. Private document storage and download endpoint (V1).
5. Upload allow-list and re-encoding (V2, H4).
6. Contact masking in chat (H2).
7. OTP limits and country allow-list (A1, A2).
8. Webhook idempotency table (W2).
9. Append-only ledger and nightly integrity job (L2, L4).
10. 2FA for staff roles (A5).

Sources: [Moyasar webhook reference](https://docs.moyasar.com/api/other/webhooks/webhook-reference), [Moyasar create webhook](https://docs.moyasar.com/api/other/webhooks/create-webhook), [DLA Piper: data protection in Saudi Arabia](https://www.dlapiperdataprotection.com/index.html?c=SA&t=law), [Akin Gump: proposed PDPL amendments](https://www.akingump.com/print/v2/content/1137625/saudi-data-and-ai-authority-proposes-amendments-to-implementing-regulations-of-the-pdpl-10-key-proposed-changes.pdf).
