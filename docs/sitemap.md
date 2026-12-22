# Sitemap

Phase 4, step 1. Three surfaces, mobile first. Live board: https://claude.ai/artifact/DEgAQPDGzQCpttJheMoVtQ

Legend: **(new)** chat, notification and webhook screens added with the launch decisions. **(P2)** later.

## Global (buyer)

- Header: search, "Delivers to: {city}", cart, messages, notifications bell, account.
- Footer: about Nawl, join as a family, terms and privacy, help.
- Mobile tab bar: Home · Categories · Cart · Messages · Account.

## Buyer — site and app

| Page | Route | Inside |
|---|---|---|
| Home | `/` | |
| Category | `/c/{category}` | Filters: city, occasion, price, "delivers to your city" |
| Search | `/search` | |
| Product | `/p/{slug}` | "Message the family" button **(new)**, reviews and real photos |
| Family store | `/f/{slug}` | Story, products, Follow |
| Cart | `/cart` | Shipping shown per family |
| Checkout | `/checkout` | mada, Apple Pay, Visa/Mastercard; order confirmation; "Payment didn't go through" with retry |
| Account | `/account` | Orders and per-family tracking with "Report a problem"; cancel before the family ships; return or problem request; write a review after delivery; favourites and followed families; addresses; notification settings **(new)**; browser push **(P2)**; delete my account and download my data (PDPL) |
| Messages | `/messages` | Conversation `/messages/{id}` **(new)** |
| Notifications | `/notifications` | **(new)** |
| Sign in / register | `/login` | Phone verification by OTP; forgot password |
| Information pages | `/about`, `/terms`, `/privacy`, `/returns`, `/shipping`, `/help`, `/contact` | About, terms, privacy, returns and exchanges, shipping policy, FAQ, contact |
| Screen states | | 404, server error, maintenance; empty cart, no search results; cookie consent banner |
| App (PWA) | `/manifest.webmanifest`, `/sw.js`, `/offline` | Install sheet, offline page (ADR 0013) |
| Dispute case | `/account/orders/{id}/problem` | Report a problem, follow the case, accept or escalate |
| Welcome | `/welcome` | First open only: three promises and "Where do we deliver?" city choice **(new)** |
| Nawl Guarantee | `/guarantee` | How the money is held, the 48-hour report window, how families are verified **(new)** |
| Custom request | `/messages/{id}/custom` | Occasion, idea, quantity, date, budget band, photo; the family replies with an offer card **(new, ADR 0014)** |
| Order placed | `/checkout/order-received/{id}` | Per-family next steps and dates, guarantee, install prompt **(new)** |
| My orders | `/account/orders` | Current and previous; track, cancel before shipping, "I received it", rate, reorder **(new)** |

## Family dashboard — `/vendor`

| Page | Route | Inside |
|---|---|---|
| Join Nawl | `/join` | Earnings and commission calculator |
| Step-by-step registration | `/vendor/register` | ID and freelance document; finish later |
| Review status | | Decision within 48 hours; if rejected: the reason and "Edit and resubmit" |
| Home | `/vendor` | Today's summary; getting-started checklist after approval |
| Products | `/vendor/products` | Add and edit from mobile; preparation time and available quantity; shipping fee per city |
| Orders | `/vendor/orders` | Order details and one "Shipped" button; cancellation and return requests |
| Messages | `/vendor/messages` | Conversation with the buyer **(new)**; "Custom offer" button **(new, ADR 0014)** |
| Reviews | `/vendor/reviews` | Reply to a review |
| Wallet | `/vendor/wallet` | Available and held balance, statement; payout request |
| Reports | `/vendor/reports` | |
| Settings | `/vendor/settings` | Store and bank account; vacation mode (pause the store); notification settings **(new)** |

Mobile tab bar: Home · Orders · Products · Messages · Wallet.

## Nawl admin — `/wp-admin` (desktop only)

| Screen | Inside |
|---|---|
| KPI dashboard | |
| Family applications | Review: approve or reject with a reason, 48-hour timer |
| Families | |
| Product review | |
| Categories and launch cities | |
| Home page banners | |
| Orders and disputes | "Report a problem" cases; returns and refunds |
| Chat reports **(new)** | Open a reported conversation (every access is logged) |
| Commission and VAT | |
| Payouts | Approve and pay |
| Payment webhook log **(new)** | Reconcile payment status with the gateway |
| Notification templates **(new)** | |
| Payment gateway settings | |
| Users and roles | Who reviews families, who sees money |
| Audit log | Every money and permission action |
| Outbound webhooks **(P2)** | |

## Open questions (need a decision)

Decided on 2026-12-22 in [ADR 0016](architecture/adr/0016-second-round-of-launch-scope-decisions.md):

1. ~~English at launch?~~ Arabic only at launch; English after launch.
2. ~~Guest checkout?~~ No password needed: the phone code at checkout creates the account.
3. ~~Launch cities?~~ Riyadh, Jeddah, Dammam and Khobar, Buraidah; other cities join a waiting list.
4. ~~Coupons?~~ Families create their own codes; Nawl-wide campaigns are paid by Nawl.

5. ~~Food documents?~~ Decided in [ADR 0018](architecture/adr/0018-food-documents-per-country.md): registration with a food activity plus a health certificate for everyone who prepares food; per-country list in [compliance/food-safety-by-country.md](compliance/food-safety-by-country.md).

No open questions remain.
