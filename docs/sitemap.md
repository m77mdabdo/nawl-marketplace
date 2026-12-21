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
| Checkout | `/checkout` | mada, Apple Pay, Visa/Mastercard; order confirmation |
| Account | `/account` | Orders and per-family tracking with "Report a problem"; favourites and followed families; addresses; notification settings **(new)**; browser push **(P2)** |
| Messages | `/messages` | Conversation `/messages/{id}` **(new)** |
| Notifications | `/notifications` | **(new)** |
| Sign in / register | `/login` | |

## Family dashboard — `/vendor`

| Page | Route | Inside |
|---|---|---|
| Join Nawl | `/join` | Earnings and commission calculator |
| Step-by-step registration | `/vendor/register` | ID and freelance document; finish later |
| Review status | | Decision within 48 hours |
| Home | `/vendor` | Today's summary |
| Products | `/vendor/products` | Add and edit from mobile; shipping fee per city |
| Orders | `/vendor/orders` | Order details and one "Shipped" button |
| Messages | `/vendor/messages` | Conversation with the buyer **(new)** |
| Wallet | `/vendor/wallet` | Available and held balance, statement; payout request |
| Reports | `/vendor/reports` | |
| Settings | `/vendor/settings` | Store and bank account; notification settings **(new)** |

Mobile tab bar: Home · Orders · Products · Messages · Wallet.

## Nawl admin — `/wp-admin` (desktop only)

| Screen | Inside |
|---|---|
| KPI dashboard | |
| Family applications | Review: approve or reject with a reason, 48-hour timer |
| Families | |
| Product review | |
| Orders and disputes | "Report a problem" cases |
| Chat reports **(new)** | Open a reported conversation (every access is logged) |
| Commission and VAT | |
| Payouts | Approve and pay |
| Payment webhook log **(new)** | Reconcile payment status with the gateway |
| Notification templates **(new)** | |
| Outbound webhooks **(P2)** | |
