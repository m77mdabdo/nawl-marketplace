# Nawl (نَوْل) — Multi-vendor marketplace system design

Dec 17, 2026 · Mohamed Abdo

## Overview

Nawl (نَوْل) is a bilingual Arabic/English marketplace where home-based productive families sell homemade food, crafts and handmade goods, and the platform earns a commission on every sale. It runs on WordPress + WooCommerce, with all marketplace logic in custom code: no Dokan, WCFM or other multi-vendor plugin.

**Goals**

- A portfolio-grade codebase: custom plugin, custom tables, REST API, block theme, tests and CI that a reviewer can read on GitHub.
- A working MVP that real families could use: open a store, list products, receive orders, track earnings, request payouts.
- Saudi-first: SAR, Arabic RTL by default, mobile-first (most vendors manage their store from a phone).

**Scope by phase**

| Area | Launch version (docs/estimate.md) | After launch |
| --- | --- | --- |
| Families | Apply with documents (food documents per ADR 0018), decision within 48 hours, store page, vacation mode | Trusted-family publishing (task 46) |
| Products | Create and edit from the phone, admin review, food label | Excel import and family coupons (task 41); stock alerts, pre-orders, price tiers (task 40) |
| Checkout | One cart, one payment (mada, Apple Pay, cards through Moyasar), split per family | Tabby and Tamara (task 37) |
| Shipping | Fee per city set by each family; families deliver themselves | Parcel types and pickup point (tasks 36, 41); courier links |
| Money | Commission 15% plus VAT, ledger with holds, payouts, refunds | ZATCA integration phase when ZATCA notifies Nawl’s wave (task 39) |
| Trust | Chat, custom offers, report a problem, disputes, reviews | Voice notes and dispute video (task 41) |
| Discovery | Categories, delivers-to-city filter, search, SEO | Ads tracking and campaign tools (task 44) |

**Success criteria for the MVP**

- A customer buys from 3 vendors in one checkout and pays once; each vendor sees only their own sub-order.
- For every completed sub-order, vendor net + platform commission = sub-order total, to the halala.
- A vendor can never read or change another vendor’s products, orders, ledger or payouts (covered by tests).
- PHPCS (WordPress-Extra) reports 0 errors; PHPStan passes; CI is green on every push.
- Live demo on a staging domain with seeded demo vendors and products.

## Actors and roles

Four roles cover the MVP; every marketplace action is gated by a custom capability, never by checking a role name.

| Role | Who | Key capabilities |
| --- | --- | --- |
| `customer` (WooCommerce) | Shopper | Buy, review purchased products, see own orders |
| `nawl_vendor` | Approved productive family | `nawl_manage_own_products`, `nawl_view_own_orders`, `nawl_update_own_order_status`, `nawl_view_own_ledger`, `nawl_request_payout`, `upload_files` |
| `nawl_moderator` | Marketplace staff | `nawl_moderate_vendors`, `nawl_moderate_products`, `nawl_view_all_orders` |
| `administrator` | Owner | All of the above + `nawl_manage_payouts`, `nawl_manage_settings` |

**Rules**

- A user who applies gets `nawl_vendor` only after approval; until then they stay `customer` with a vendor row in status `pending`.
- Ownership is checked on every read and write: `vendor_id` of the object must equal the current user’s vendor id (helper `nawl_current_vendor_id()`), in addition to the capability.
- Vendors never enter wp-admin. `admin_init` redirects users who only have `nawl_vendor` to the frontend vendor dashboard, and the admin bar is hidden for them.
- Suspending a vendor keeps their data, unpublishes their products and blocks payout requests.

## Architecture

Two pieces of custom code sit on WordPress + WooCommerce: `nawl-core` (all marketplace logic) and `nawl-theme` (all presentation). WooCommerce is extended only through hooks, filters and public APIs, never edited.

*Diagram: nawl-core adds the marketplace on top of WooCommerce through hooks (System architecture · theme, WooCommerce, nawl-core, data)*

Customer (browser)\
Vendor (phone)\
Admin / moderator\
nawl-theme

Customers and vendors only touch the theme and its blocks; staff work in wp-admin; everything marketplace-specific runs in nawl-core and stores its data in its own tables.

**Stack**

| Layer | Choice |
| --- | --- |
| Runtime | PHP 8.2+, MySQL 8, Nginx, Redis |
| CMS + commerce | WordPress (latest), WooCommerce (latest) with HPOS |
| Custom code | `nawl-core` plugin (OOP, PSR-4, namespace `Nawl\Core`), `nawl-theme` block theme |
| Frontend | Gutenberg blocks (apiVersion 3), Interactivity API, `@wordpress/scripts` |
| Background jobs | Action Scheduler (ships with WooCommerce) |
| Local dev | `wp-env` (Docker), WP-CLI |

**nawl-core folder structure**

```
nawl-core/
├── nawl-core.php          # header, constants, bootstrap
├── uninstall.php
├── composer.json          # PSR-4: Nawl\Core\ => src/
├── src/
│   ├── Plugin.php         # service container, hooks registration
│   ├── Install/           # Schema, Upgrader
│   ├── Auth/              # Roles, Ownership
│   ├── Vendors/           # Repository, Application, Documents
│   ├── Products/          # VendorProductGuard, Moderation
│   ├── Shipping/          # Packages, VendorRateMethod
│   ├── Orders/            # OrderSplitter, StatusSync, ShippedStatus
│   ├── Money/             # Halalas, CommissionCalculator, Ledger
│   ├── Payouts/           # PayoutService
│   ├── Rest/              # nawl/v1 controllers
│   ├── Admin/             # Settings, list tables
│   ├── Emails/            # WC_Email subclasses
│   ├── Seo/               # JSON-LD, sitemaps
│   └── Cli/               # wp nawl seed
├── blocks/                # nawl/* dynamic blocks (block.json + render.php)
├── templates/emails/
├── languages/
└── tests/                 # unit/, integration/
```

Each module registers its own hooks from one `register()` method, so modules can be tested and switched off on their own.

## Data model

WooCommerce keeps owning products, orders and customers; custom tables (below, including the rows added for ADRs 0016 to 0019) hold everything marketplace-specific (the chat, notification and webhook tables are listed under Messaging, notifications and webhooks), created with `dbDelta()` and versioned by the option `nawl_db_version`.

**Reuse of WooCommerce data**

- Product ownership = `wp_posts.post_author` (already indexed) + meta `_nawl_vendor_id` for fast joins in reports.
- Orders: one parent order (what the customer pays) + one child order per vendor (`parent_id` = parent order). Child orders carry meta `_nawl_vendor_id`. All order access goes through `wc_get_order()` / `wc_get_orders()` so HPOS works; the plugin declares HPOS compatibility.
- Money is stored as integer minor units (`BIGINT`, halalas for SAR) plus a `currency CHAR(3)` on every amount, and calculated with `Money::toMinor( amount, currency )`, never as floats; KWD, BHD and OMR use three decimals (ADR 0003). Money columns below are listed by name; each is `…_minor` plus `currency` in the schema.

**Custom tables** (prefix `{$wpdb->prefix}nawl_`)

| Table | Key columns | Indexes |
| --- | --- | --- |
| `vendors` | `id`, `user_id`, `store_name`, `slug`, `status` (pending, approved, suspended, rejected), `city`, `phone`, `bio`, `logo_id`, `banner_id`, `commission_rate` (NULL = global), `payout_details_enc`, `rating_avg`, `rating_count`, `created_at`, `updated_at` | UNIQUE `user_id`, UNIQUE `slug`, `status`, `city` |
| `vendor_docs` | `id`, `vendor_id`, `doc_type`, `file_path` (private folder, not the media library), `status`, `reviewed_by`, `reviewed_at`, `note` | `vendor_id` |
| `commissions` | `id`, `order_id` (child), `parent_order_id`, `vendor_id`, `gross`, `shipping`, `rate`, `commission`, `vat_on_commission`, `vendor_net`, `status` (pending, earned, reversed), `created_at` | UNIQUE `order_id`, (`vendor_id`, `status`) |
| `ledger` | `id`, `vendor_id`, `entry_type` (sale\_credit, commission\_debit, refund\_debit, payout\_debit, adjustment), `amount` (signed), `balance_after`, `ref_type`, `ref_id`, `available_at`, `created_by`, `created_at` | (`vendor_id`, `id`), (`ref_type`, `ref_id`), `available_at` |
| `payouts` | `id`, `vendor_id`, `amount`, `status` (requested, approved, paid, rejected), `method`, `transfer_ref`, `admin_note`, `requested_at`, `processed_by`, `processed_at` | (`vendor_id`, `status`), `status` |
| `vendor_shipping` | `id`, `vendor_id`, `city`, `fee`, `free_over`, `delivery_days`, `pickup_enabled` | UNIQUE (`vendor_id`, `city`) |
| `vendor_docs` (added, ADR 0018) | `country, person_name, doc_number_hash, issuer, issued_at, expires_at, reminded_at` | `(status, expires_at)` for the daily expiry job |
| `stock_alerts` | `id, product_id, user_id, channel, created_at, sent_at` | `UNIQUE (product_id, user_id), (product_id, sent_at)` |
| `repeat_reminders` | `id, user_id, source_order_id, every_days, next_at, status` (never charges; one tap re-creates the cart) | `(status, next_at), user_id` |
| `consents` | `id, user_id (nullable), visitor_hash, statistics, ads, policy_version, created_at`; append-only, the latest row wins | `user_id, visitor_hash` |
| `event_outbox` | `id, event_id, name, platform, order_id, payload_json (hashed ids only), status, attempts, sent_at` (server-side ad events, ads.md) | `UNIQUE (event_id, platform), (status, attempts)` |
| `data_requests` | `id, user_id, type (access, correct, delete), status, due_at, handled_by, closed_at` (PDPL) | `(status, due_at)` |
| `ledger_holds` | `id, vendor_id, ref_type, ref_id, amount_minor, currency, reason, created_at, released_at` (disputes hold money without editing the append-only ledger) | `(vendor_id, released_at), (ref_type, ref_id)` |

**Kept in WooCommerce meta, not new tables:** food label (`_nawl_ingredients`, `_nawl_allergens`, `_nawl_best_before_days`, `_nawl_licence_ref`), pre-order (`_nawl_preorder_until`, `_nawl_ships_from`), quantity price tiers (`_nawl_price_tiers` as JSON in minor units), Nawl-funded or family-funded coupons (`shop_coupon` with `_nawl_vendor_id` and `_nawl_funded_by`), instalment orders (`_nawl_bnpl_provider`, `_nawl_bnpl_payment_id`), and campaign UTM on the parent order (`_nawl_utm`). Support conversations reuse `conversations` with `type = support`.

**Integrity rules**

- The ledger is append-only: no UPDATE or DELETE from code. Corrections are new `adjustment` rows with a reason.
- Vendor balance = the last `balance_after` for that vendor; available balance = sum of rows with `available_at <= NOW()` minus active rows in `ledger_holds`. Every ledger write (sales, refunds, payouts, adjustments) goes through one `Ledger::append()` that locks the vendor row (`SELECT … FOR UPDATE` on `nawl_vendors`) inside a transaction, so two jobs finishing at the same moment cannot compute `balance_after` from the same stale row.
- `payout_details_enc` (bank name, IBAN) is encrypted with `sodium_crypto_secretbox()` using a key defined in `wp-config.php` (`NAWL_ENC_KEY`), never stored in plain text and never sent in REST responses except masked (last 4).

* **Phase 5 change (ADR 0003):** every money column above (`gross`, `shipping`, `commission`, `vat_on_commission`, `vendor_net`, `amount`, `balance_after`, `fee`, `free_over`) becomes `BIGINT …_minor` plus `currency CHAR(3)`; `nawl_to_halalas()` becomes `Money::toMinor( amount, currency )`. Extra indexes are listed in docs/architecture/performance-budget.md.

## Core flows

The money path is the heart of the system: one payment in, split per vendor, commission booked when a sub-order completes, cash out through payout requests.

**1. Vendor onboarding**

1. A visitor reads `/join` (earnings calculator, documents needed) and registers at `/vendor/register` in 4 steps: account, store, bank account, review; documents per country (ADR 0018).
2. Plugin creates a `vendors` row (`pending`) and stores files in `wp-content/uploads/nawl-private/` (blocked by `.htaccess` / Nginx rule, served only through a capability-checked download endpoint).
3. Moderator approves or rejects with a note. Approval adds the `nawl_vendor` role, creates default shipping rows, and emails the vendor.

**2. Product listing**

1. Vendor creates a product from the frontend dashboard; it is saved as `pending` with `post_author` = vendor.
2. Moderator publishes or returns it with a note. Setting `nawl_auto_publish_trusted` lets approved vendors skip review after N published products.

**3. Cart and shipping**

1. `woocommerce_cart_shipping_packages` groups cart items into one package per vendor.
2. The `nawl_vendor_rate` shipping method returns each vendor’s fee for the customer’s city (free above `free_over`, or local pickup).
3. The customer sees one shipping line per vendor and pays one total.

**4. Order splitting**

1. Hook on order creation (`woocommerce_checkout_order_created` for classic checkout and `woocommerce_store_api_checkout_order_processed` for block checkout).
2. If the order has items from 2+ vendors, enqueue an Action Scheduler job `nawl_split_order` (idempotent: skipped if children already exist).
3. The job creates one child order per vendor with its line items, shipping line and totals, `parent_id` = parent, meta `_nawl_vendor_id`. Stock is reduced only once (on the parent).
4. Payment stays on the parent. When the parent becomes `processing`, children move to `processing`; vendors then move their own child to `shipped` (custom status `wc-nawl-shipped`). A child becomes completed when the buyer taps “I received it”, or automatically 5 days after shipped; the vendor cannot complete it. Parent completes when all children complete.

**5. Commission and ledger**

1. On child `processing`: write a `commissions` row as `pending` with rate = vendor override or global rate (default set in settings), commission and VAT on commission.
2. On child `completed`: mark commission `earned`, and write two ledger rows: `sale_credit` (+gross + shipping: the family keeps shipping in full) and `commission_debit` (−commission − VAT), both with `available_at` = completion time + hold days (setting, default 2 = the buyer’s 48-hour window to report a problem; an open dispute keeps the money held until it is decided). The ledger stays append-only, so a dispute does not edit `available_at`: it writes a row in `ledger_holds` (`vendor_id`, `ref_type`, `ref_id`, `amount_minor`, `currency`, `created_at`, `released_at`), and available balance = available rows minus active holds. The decision releases the hold and writes any refund as a new row.
3. Formula: `vendor_net = gross + shipping − commission − vat_on_commission`, rounded per line in halalas.

**6. Refunds and cancellations**

1. A refund on a child order (`woocommerce_order_refunded`) writes `refund_debit` for the refunded amount and gives back the matching share of commission.
2. Cancelling a child before completion sets its commission to `reversed`; no ledger rows are needed because none were written yet.

**7. Payouts**

1. Vendor requests a payout up to their available balance (minimum set in settings).
2. A `payout_debit` row is written immediately, so the same money cannot be requested twice.
3. Admin approves; the money is sent through the gateway's payout API (ADR 0004) and marked `paid` with the provider's reference when the provider confirms. Until that contract is signed (docs/decisions-needed.md), the sandbox records a manual transfer reference. A rejected payout writes a reversing `adjustment` row.

**8. Reviews**

Only verified buyers can review (WooCommerce setting). After each approved review, the vendor’s `rating_avg` and `rating_count` are recalculated from their products’ reviews.

## REST API and hooks

All marketplace endpoints live under `nawl/v1`; each route has a `permission_callback` (capability + ownership) and an `args` schema with `sanitize_callback` and `validate_callback`. The vendor dashboard uses this API with the `wp_rest` nonce.

| Method | Route | Access | Purpose |
| --- | --- | --- | --- |
| GET | `/vendors` | Public | Approved vendors, filter by city/category, paginated |
| GET | `/vendors/{slug}` | Public | Store profile, rating, product count |
| POST | `/vendor/apply` | Logged-in | Submit vendor application + documents |
| GET, PATCH | `/vendor/me` | `nawl_vendor` | Read and update own store profile |
| GET, PUT | `/vendor/shipping` | `nawl_vendor` | Own shipping rates by city |
| GET | `/vendor/orders` | `nawl_vendor` | Own child orders, filter by status |
| PATCH | `/vendor/orders/{id}` | `nawl_vendor` + owner | Move to `shipped` only; completion comes from the buyer or the 5-day timer, never from the family |
| GET | `/vendor/ledger` | `nawl_vendor` | Own ledger rows, paginated |
| GET | `/vendor/balance` | `nawl_vendor` | Total and available balance |
| POST | `/vendor/payouts` | `nawl_vendor` | Request a payout |
| GET | `/admin/payouts` | `nawl_manage_payouts` | Payout queue |
| PATCH | `/admin/payouts/{id}` | `nawl_manage_payouts` | Approve, reject or mark paid |
| PATCH | `/admin/vendors/{id}` | `nawl_moderate_vendors` | Approve, reject or suspend |

Vendor products use the WooCommerce REST API (`wc/v3/products`) filtered through `woocommerce_rest_check_permissions` and `woocommerce_rest_product_object_query`, so vendors only see and edit their own products.

**WooCommerce hooks used**

| Hook | Use |
| --- | --- |
| `woocommerce_cart_shipping_packages` | One shipping package per vendor |
| `woocommerce_shipping_methods` | Register `nawl_vendor_rate` |
| `woocommerce_checkout_order_created`, `woocommerce_store_api_checkout_order_processed` | Queue the order split |
| `woocommerce_order_status_changed` | Sync parent/child status, book commission |
| `woocommerce_order_refunded` | Ledger reversal |
| `wc_order_statuses`, `woocommerce_register_shop_order_post_statuses` | Custom `wc-nawl-shipped` status |
| `before_woocommerce_init` | Declare HPOS and cart/checkout blocks compatibility |

**Hooks the plugin exposes** (so it stays extensible): filters `nawl_commission_rate`, `nawl_hold_days`, `nawl_split_order_items`; actions `nawl_vendor_approved`, `nawl_order_split`, `nawl_commission_earned`, `nawl_payout_paid`.

## Launch decisions

Three decisions are fixed as working assumptions so the screens and the code can go ahead; each can be changed before launch without redesign.

| Decision | Working assumption | Why | What it shapes |
| --- | --- | --- | --- |
| Payment at launch | mada, Apple Pay and Visa/Mastercard through Moyasar (Tap as the second provider, ADR 0005); Tabby and Tamara after launch (ADR 0019); sandbox first | The methods Saudi buyers use most; one gateway keeps webhooks and reconciliation simple | Checkout, payment webhooks, task 15 |
| Shipping | Each family ships herself (her own driver or a delivery app) and sets a fee per city; a carrier integration comes later | No carrier contract is needed for the MVP, and families already deliver this way | Per-vendor shipping, order statuses, vendor dashboard |
| Vendor review time | A decision within 48 hours, shown to the applicant | The journey map shows waiting without a date as a drop-off point | Sign-up screens, moderation queue, notifications |

## Messaging, notifications and webhooks

Three platform services sit beside the money path: a buyer–vendor chat inside the app, one notification service for every channel, and signed webhooks for payment events. All three run inside `nawl-core`, with background work on Action Scheduler.

**Buyer–vendor chat**

- A conversation belongs to one buyer, one vendor and one context: a product (questions before buying) or a child order (after buying). Opening the same context again reuses the conversation.
- Messages carry text and up to 3 images (JPEG, PNG or WebP, 5 MB each). Images are re-encoded, EXIF stripped, stored in `nawl-private` and served through a capability-checked endpoint.
- Delivery uses the REST API with polling every 10 s while the chat is open and 60 s in the background, so it runs on ordinary hosting with no websocket server. The client hides this behind one module so it can move to server-sent events later.
- Read receipts and unread counts per conversation; a new message also goes through the notification service.
- Trust: phone numbers and outside links are masked until the buyer has an order with that vendor, so payment stays protected. Each user can send 20 messages a minute. Both sides can report a conversation.
- Moderators open a conversation only when it is reported or tied to a refund, and every opening is written to an audit log.
- Messages are kept 24 months after the last message, then deleted (PDPL); deleting an account deletes its messages.

**Notifications**

- One service: an event comes in, the service finds the recipients, checks each person’s preferences and sends on every allowed channel. Sending is queued on Action Scheduler and retried 3 times with backoff.
- Channels: in-app (bell with unread count), email, WhatsApp (Business Cloud API templates, opt-in only) and web push (P2).
- Events at launch: order placed, child order shipped, order delivered, new chat message, vendor application approved or rejected, product approved or returned, payout paid, new review.
- Every notification row stores its channel, status and provider message id, so failed sends are visible in the admin.
- Development uses test credentials and logs messages instead of sending them.

**Webhooks**

- Inbound, payment gateway: `POST /wp-json/nawl/v1/webhooks/{provider}`. The handler verifies the event the way each provider requires (Moyasar puts a shared secret token in the body; Tap signs a header), never trusts the body for money but fetches the payment from the gateway API, stores the raw event with a unique (provider, event\_id) so a repeated delivery is ignored, answers 200 within 2 s and processes the event in a background job.
- The job updates the WooCommerce order only through the gateway’s verified status; if the webhook and the order disagree, the job asks the gateway API and logs the mismatch.
- Inbound, WhatsApp: delivery and read statuses update the notification rows.
- Outbound (P2): order and payout events sent to URLs the admin registers, signed with HMAC-SHA256, retried with exponential backoff for up to 24 hours, then moved to a failed list in the admin.

**New tables** (prefix `{$wpdb->prefix}nawl_`)

| Table | Holds | Key columns |
| --- | --- | --- |
| `conversations` | One row per buyer, vendor and context | buyer\_id, vendor\_id, context\_type, context\_id, last\_message\_at, unique (buyer\_id, vendor\_id, context\_type, context\_id) |
| `messages` | Chat messages | conversation\_id, sender\_id, body, attachments (JSON), read\_at, created\_at |
| `notifications` | Every notification sent or queued | user\_id, event, channel, status, payload (JSON), provider\_ref, read\_at |
| `notification_prefs` | Channels each user allows per event | user\_id, event, channel, enabled |
| `webhook_events` | Raw inbound webhook events | provider, event\_id (unique with provider), signature\_ok, status, payload, processed\_at |
| `webhook_endpoints` | Outbound webhook targets (P2) | url, secret, events, active |

**New REST routes**

| Method and route | Who | Purpose |
| --- | --- | --- |
| `GET /nawl/v1/conversations` | Buyer, vendor | List my conversations with unread counts |
| `POST /nawl/v1/conversations` | Buyer | Open or reuse a conversation for a product or order |
| `GET /nawl/v1/conversations/{id}/messages?after=` | Members | New messages since a message id (polling) |
| `POST /nawl/v1/conversations/{id}/messages` | Members | Send a message (rate limited) |
| `POST /nawl/v1/conversations/{id}/report` | Members | Report a conversation |
| `GET /nawl/v1/notifications` | Signed-in user | My notifications and unread count |
| `POST /nawl/v1/notifications/read` | Signed-in user | Mark notifications as read |
| `PUT /nawl/v1/notification-prefs` | Signed-in user | Change channel preferences |
| `POST /nawl/v1/webhooks/{provider}` | Payment gateway, WhatsApp | Signed inbound events |

## Custom orders: offers in the chat

A buyer can ask a family for something that is not in the catalogue (a size, a quantity, a name on a card). The family answers with a priced offer inside the conversation, and the buyer pays it through the normal checkout. Decision: ADR 0014.

1. Buyer posts a custom request (`POST /conversations/{id}/custom-requests`): occasion, description, quantity, needed-by date, budget band, up to 3 photos.
2. Family posts an offer (`POST /conversations/{id}/offers`): title, details, price in minor units, delivery date, valid for 24 or 48 hours. Stored in `{prefix}nawl_offers` and shown as an offer card message.
3. Buyer accepts (`POST /offers/{id}/accept`, with an idempotency key). The server creates a private one-off WooCommerce product (hidden from the catalogue, quantity 1, bought only by this buyer) at the locked price and adds it to the cart. The price is never taken from the client.
4. Checkout, order split, commission, ledger and disputes are unchanged: an offer becomes a normal child order.
5. An Action Scheduler job expires open offers; a family can withdraw an offer until it is accepted.

Table `offers`: `id`, `conversation_id`, `vendor_id`, `buyer_id`, `title`, `details`, `price_minor`, `currency`, `deliver_by`, `expires_at`, `status` (open, accepted, paid, withdrawn, expired), `product_id`, `created_at`. Indexes: (`conversation_id`, `id`), (`status`, `expires_at`).

Risks: a family pushes the buyer to pay outside Nawl (chat masking and the report button stay on; offers are the only priced path), and a tampered accept (server re-reads the offer, checks the buyer, status and expiry, and locks the row).

Backlog: task 35, P1, week 5, depends on the order split (task 9), the payment gateway (task 15) and chat (task 21).

## Mobile app: Progressive Web App

Decision (ADR 0013): at launch Nawl is installable as a Progressive Web App, not a native app. The same site serves the browser and the installed app, so there is one codebase, one review process and no app-store fees or approval delays.

- **Manifest:** `manifest.webmanifest` with name نَوْل, short name Nawl, `dir: rtl`, `lang: ar`, theme colour `#9E4F36`, background `#F6F1E7`, icons 192, 512 and maskable from the logo pack, `display: standalone`, start URL `/?source=pwa`.
- **Service worker** (`/sw.js`, scope `/`): caches the app shell, fonts and the offline page; network-first for HTML; never caches cart, checkout, account, dashboard, REST or webhook routes; versioned so a release replaces it cleanly.
- **Install prompt:** a quiet banner after the second visit or the first order, never on first load; iOS gets a short “Add to Home Screen” hint because Safari has no prompt.
- **Offline page:** brand page that says the connection dropped and keeps the cart.
- **Push:** web push through the notification service as one more channel (task 26, P2); iOS supports it only for apps added to the Home Screen.
- **Native app later:** if store presence becomes necessary, wrap the PWA (Trusted Web Activity on Android) before considering a native rewrite.

## Security, privacy and compliance

Every request path is checked for capability, ownership, nonce and input/output safety; this is the checklist each task’s review must pass.

**Application security**

- `defined( 'ABSPATH' ) || exit;` at the top of every PHP file.
- Capability + ownership in every REST `permission_callback`, admin page and AJAX handler (no `__return_true` except on public read routes).
- Nonces: `wp_rest` for the REST API, `wp_nonce_field()` / `check_admin_referer()` for admin forms.
- Input: `sanitize_text_field()`, `absint()`, `sanitize_email()`, `wc_format_decimal()` for money; output: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`.
- SQL only through `$wpdb->prepare()` or `$wpdb->insert()/update()` with formats; table names from a single constant map.
- Uploads: allow-list of MIME types (jpg, png, webp, pdf) checked with `wp_check_filetype_and_ext()`, max 5 MB, random file names, private folder for vendor documents.
- Rate limiting with transients on `/vendor/apply`, login and payout requests (for example 5 attempts per 15 minutes per user/IP).
- Money safety: payout request runs inside a DB transaction with a row lock on the vendor (`SELECT ... FOR UPDATE`) so two parallel requests cannot overdraw.
- Production: `WP_DEBUG` false, `DISALLOW_FILE_EDIT` true, secrets only in `wp-config.php` / environment, `.env` and keys never committed.

**Privacy**

- Vendors see the buyer’s name, phone and delivery address only for their own active orders; the address is hidden 30 days after completion (setting).
- Register personal-data exporters and erasers (`wp_privacy_personal_data_exporters` / `_erasers`) for vendor data.
- Saudi Personal Data Protection Law (PDPL): privacy policy page, consent checkbox on vendor application, data stored only as long as needed. Confirm exact obligations with a legal advisor before launch.

**Tax (Saudi Arabia)**

- The platform’s commission is a service subject to 15% VAT, stored separately as `vat_on_commission`.
- Saudi VAT registration is mandatory above SAR 375,000 of annual taxable supplies and optional from SAR 187,500 ([ZATCA](https://www.zatca.gov.sa/en/eServices/Pages/eServices_002.aspx)); many productive families sit below that, so product prices default to VAT-exempt per vendor, with a per-vendor “VAT registered” flag and VAT number for those above it.
- VAT on commission is charged only while Nawl is VAT-registered (a country setting). Once registered, ZATCA’s phase 1 (generation) applies from the first invoice: compliant electronic commission invoices, with a QR code on simplified invoices. Phase 2 (integration with ZATCA) follows when ZATCA notifies Nawl’s wave, at least 6 months ahead (task 39). Registration at launch is an owner decision (docs/decisions-needed.md); confirm with an accountant.

## Performance and scalability

The target is a fast store page on a phone over 4G: LCP under 2.5 s and no query count that grows with the number of products on a page.

- **HPOS on** from day one; all order reads through `wc_get_orders()` with `meta_query` only on indexed keys, vendor filters on custom tables instead of postmeta where possible.
- **No N+1**: vendor data for product grids is loaded in one query (`nawl_prime_vendors( $ids )`) and kept in the object cache.
- **Object cache**: Redis (`redis-cache` plugin) on the server; vendor profile, balance and rating cached with cache groups and cleared on change.
- **Background work** through Action Scheduler: order splitting, commission booking, emails, rating recalculation, nightly ledger check (sum of rows = last `balance_after`).
- **Assets**: scripts and styles enqueued only on pages that use them; block styles loaded per block (`wp_enqueue_block_style`); no jQuery on the frontend dashboard.
- **Images**: WebP, fixed `add_image_size()` sizes for grid and store banner, `loading="lazy"` except the first image above the fold, explicit width and height.
- **Page cache** for public pages (store, product, category); logged-in, cart, checkout and dashboard pages excluded.
- **Pagination** everywhere: REST routes cap `per_page` at 50; admin tables use `WP_List_Table` with server-side paging.

## UI/UX

A custom block theme (`nawl-theme`) with Arabic RTL as the default and English as the second language; the vendor dashboard lives on the frontend, built with custom blocks and the Interactivity API on top of the `nawl/v1` API.

**Pages**

| Page | URL | Audience | Main content |
| --- | --- | --- | --- |
| Home | `/` | Everyone | City-aware products, categories, families, the guarantee |
| Category | `/c/{category}` | Buyers | Delivers-to-city filter, occasion, price, preparation time |
| City page | `/{city}/{category}` | Buyers from search and ads | Products that deliver to that city (indexed from 6 products) |
| Search | `/search` | Buyers | Families first, then products |
| Family store | `/f/{slug}` | Buyers | Cover, story, verified badge, products |
| Product | `/p/{slug}` | Buyers | Gallery, price, delivery to the buyer’s city, ask the family |
| Cart and checkout | `/cart`, `/checkout` | Buyers | Items grouped by family, one shipping line per family |
| Join | `/join` | Families | Earnings calculator, documents needed |
| Family dashboard | `/vendor` | Families | Orders, products, messages, wallet, documents, settings |
| My account | `/account` | Buyers | Orders with per-family tracking, addresses, favourites |

Every route, with the screens that draw it: docs/sitemap.md.

**Custom blocks** (`nawl/*`, apiVersion 3, dynamic with `render.php`): vendor card, vendor grid, store header, vendor products, shipping-by-city notice, earnings summary, orders table, payout request form.

**Design direction**

- Warm, handmade feel without looking like a template: cream backgrounds, one terracotta accent, deep green-black text, real photos of products, generous spacing.
- Arabic-first type: IBM Plex Sans Arabic for the interface, Reem Kufi for display headings, Montserrat only in the wordmark; English falls back to IBM Plex Sans.
- Logical CSS properties only (`margin-inline-start`, `padding-inline`) so RTL and LTR need no separate stylesheet.
- Mobile-first dashboard: bottom tab bar on phones, big touch targets (min 44 px), order status changed in one tap.
- Motion respects `prefers-reduced-motion`; contrast meets WCAG AA.

**Design tokens** (`theme.json`)

| Token | Value | Use |
| --- | --- | --- |
| `wool` | `#F6F1E7` | Page background |
| `surface` | `#FFFDF8` | Cards, sheets, inputs |
| `sand` | `#E8DECB` | Quiet fills, chips, skeletons |
| `border` / `border-strong` | `#D9CDB6` / `#857561` | Hairlines / input and button outlines (3:1) |
| `ink` / `ink-muted` | `#2B2622` / `#6B6158` | Text / secondary text |
| `fuwwa` / `fuwwa-strong` | `#9E4F36` / `#84402B` | The one accent: primary action / hover |
| `olive`, `nila` | `#5E6546`, `#3A4A68` | Badges / links and focus ring |
| `success` / `warning` / `danger` | `#4A6636` / `#8A5E0F` / `#A3322A` | Statuses, always with words |

The source of truth is brand/tokens.json (light and dark values, type scale, spacing, radius); `theme.json` is generated from it.

## Testing, quality and DevOps

Nothing is called done until its tests run green in CI and the output is shown; the money logic (split, commission, ledger, payouts) gets the heaviest coverage.

| Layer | Tool | What it covers |
| --- | --- | --- |
| Code style | PHPCS + WPCS (`WordPress-Extra`, `WordPress-Docs`) | Escaping, nonces, prefixes, i18n, formatting |
| Static analysis | PHPStan level 6 + `szepeviktor/phpstan-wordpress` + WooCommerce stubs | Types, wrong arguments, dead code |
| Unit | PHPUnit + Brain Monkey | Pure calculators: commission, halala rounding, balance |
| Integration | PHPUnit + `WP_UnitTestCase` (WP test suite + WooCommerce) | Order split, status sync, ledger rows, REST permissions, ownership |
| End-to-end | Playwright (`@wordpress/e2e-test-utils-playwright`) | Multi-vendor checkout, vendor ships order, payout request |
| JS | `@wordpress/scripts` lint + build | Blocks and dashboard scripts |

**Must-have test cases**

- Cart with items from 3 vendors produces 3 child orders with correct items, shipping and totals.
- Running the split job twice creates no duplicates.
- Vendor A gets 403 on vendor B’s order, ledger, product and payout (every route).
- Commission + vendor net = sub-order total for rates 0%, 7.5%, 10%, 15% and odd prices (e.g. 9.99 × 3).
- Refund after completion writes the right reversal; a payout cannot exceed available balance, even with 2 parallel requests.

**Environments and pipeline**

- Local: `wp-env` (Docker) with WooCommerce, `nawl-core`, `nawl-theme` and a WP-CLI seeder `wp nawl seed --vendors=8 --products=60` for demo data.
- Repo: monorepo `nawl` with `plugins/nawl-core`, `themes/nawl-theme`, `tests/e2e`, `.github/workflows`; Composer and npm lock files committed.
- CI (GitHub Actions) on every push and PR: PHPCS, PHPStan, PHPUnit on PHP 8.2 and 8.3 × latest WordPress + WooCommerce, JS build, Playwright on main.
- Deploy: GitHub Actions builds artifacts and rsyncs the plugin and theme to a staging site on a VPS; production deploy is manual and needs your approval.
- Git: conventional commits, authored as Mohamed Abdo only.

## Task backlog

46 tasks (25 to 34 from the PWA decision and Phase 5; 35 to 46 from the design review, the simulated walkthroughs and ADRs 0014 to 0020). The Week column is the order of work, not a calendar: the estimate is about 1,640 hours, and the launch version about 1,140 hours (34 tasks, task 24 included), roughly 19 weeks with two developers or 38 alone (docs/estimate.md); the money path (tasks 9 to 13) is the critical part, so tasks 1 to 11 and the notification service (task 20) are P0 and must finish by the end of week 4. Payment webhooks (task 22) are P0 in week 5.

| # | Task | Priority | Status | Depends on | Week |
| --- | --- | --- | --- | --- | --- |
| 1 | Repo, wp-env, tooling and CI | P0 | Not started | — | 1 |
| 2 | `nawl-core` bootstrap and DB schema v1 | P0 | Not started | 1 | 1 |
| 3 | Roles and capabilities | P0 | Not started | 2 | 1 |
| 4 | Block theme skeleton, tokens, RTL | P0 | Not started | 1 | 1 |
| 5 | Vendor application and approval | P0 | Not started | 3 | 2 |
| 6 | Store page and vendors directory | P0 | Not started | 4, 5 | 2 |
| 7 | Vendor product management | P0 | Not started | 5 | 2–3 |
| 8 | Per-vendor shipping | P0 | Not started | 7 | 3 |
| 9 | Order splitting and status sync | P0 | Not started | 8 | 3 |
| 10 | Commission engine and ledger | P0 | Not started | 9 | 4 |
| 11 | Vendor dashboard: orders and earnings | P0 | Not started | 9, 10 | 4 |
| 12 | Refunds and cancellations | P1 | Not started | 10 | 5 |
| 13 | Payouts | P1 | Not started | 10 | 5 |
| 14 | Reviews and vendor rating | P1 | Not started | 9 | 5 |
| 15 | Payment gateway in sandbox mode | P1 | Not started | 9 | 5 |
| 16 | Email templates (sent through task 20) | P1 | Not started | 20 | 5 |
| 17 | SEO and JSON-LD | P1 | Not started | 6 | 6 |
| 18 | E2E, security and performance pass | P0 | Not started | 1–25, 27–31, 34–40 | 6 |
| 19 | Demo seeder and staging deploy | P1 | Not started | 18 | 6 |
| 20 | Notification service: in-app, email, WhatsApp | P0 | Not started | 2, 3 | 4 |
| 21 | Buyer–vendor chat | P1 | Not started | 9, 20 | 5 |
| 22 | Payment webhooks and reconciliation | P0 | Not started | 15 | 5 |
| 23 | Outbound webhooks | P2 | Not started | 22 | 6 |
| 24 | Journey features: delivers-to-city filter, report a problem, follow and reorder, earnings calculator | P1 | Not started | 6, 9, 20 | 5 |
| 25 | PWA: web app manifest, service worker, install prompt, offline page | P1 | Not started | 4 | 5 |
| 26 | Web push notifications for the installed app | P2 | Not started | 20, 25 | 7 |
| 27 | Money in integer minor units with currency (ADR 0003) | P0 | Not started | 2 | 1 |
| 28 | Country configuration module (ADR 0011) | P1 | Not started | 2 | 2 |
| 29 | Security hardening: staff 2FA, OTP limits, IBAN-change payout hold | P0 | Not started | 3, 13 | 5 |
| 30 | Audit log for money, roles and moderation | P0 | Not started | 2 | 2 |
| 31 | Lighthouse CI and performance budget checks | P1 | Not started | 1, 4 | 3 |
| 32 | Returns and disputes flow | P1 | Not started | 12, 21 | 7 |
| 33 | Privacy: data export and erase, retention jobs, cookie consent | P1 | Not started | 2 | 7 |
| 34 | Vacation mode, preparation time and weekly stock | P1 | Not started | 7 | 4 |
| 35 | Custom orders: requests and offers in the chat (ADR 0014) | P1 | Not started | 9, 15, 21 | 5 |
| 36 | Launch rules (ADR 0015): parcel types and same-city chilled food, company invoices and vendor VAT number, relative payout accounts, helper accounts | P1 | Not started | 3, 5, 7, 8, 13 | 6 |
| 37 | Instalments: Tabby and Tamara, server-side confirmation, refunds (ADR 0019) | P1 | Not started | 15, 22 | 6 |
| 38 | National Address API: short address lookup with manual fallback | P1 | Not started | 8 | 6 |
| 39 | ZATCA e-invoicing for commission invoices, retry queue | P1 | Not started | 10, 13 | 6 |
| 40 | Stock alerts, pre-orders, quantity tiers, repeat reminders (ADR 0016) | P1 | Not started | 7, 20 | 6 |
| 41 | Family coupons, Excel product import, pickup point, size-based shipping, voice notes, dispute video (ADR 0016) | P2 | Not started | 7, 8, 10, 21 | 7 |
| 42 | Food documents, expiry job and product labels (ADR 0018) | P1 | Not started | 5, 7 | 3 |
| 43 | Admin finance reconciliation, buyers and PDPL requests, campaigns, support inbox | P1 | Not started | 10, 22, 33 | 7 |
| 44 | Ads: consent manager, tags, server-side events, UTM builder (docs/ads.md) | P2 | Not started | 22, 33 | 7 |
| 45 | Family print screen, invoices and documents page, store profile | P1 | Not started | 11, 39 | 6 |
| 46 | Trusted-family publishing and Hijri date helper (ADR 0020) | P1 | Not started | 7, 28 | 6 |

**Task specs**

- 1\. Repo, wp-env, tooling and CI

  **Goal:** a repo where every push is linted, analysed and tested. **Files:** `.wp-env.json`, `composer.json`, `phpcs.xml.dist`, `phpstan.neon.dist`, `phpunit.xml.dist`, `package.json`, `.github/workflows/ci.yml`, `README.md`. **Requirements:** WordPress + WooCommerce in wp-env, WPCS WordPress-Extra, PHPStan level 6 with WP and WC stubs, PHP 8.2/8.3 matrix. **Acceptance:** `npx wp-env start` gives a working site; `composer lint`, `composer analyse`, `composer test` run locally and in CI; CI green on the first commit. **Tests:** one smoke test proving the plugin loads.
- 2\. nawl-core bootstrap and DB schema v1

  **Goal:** plugin skeleton and the six custom tables. **Files:** `nawl-core.php`, `src/Plugin.php`, `src/Install/Schema.php`, `src/Install/Upgrader.php`, `uninstall.php`, `languages/nawl-core.pot`. **Requirements:** PSR-4 autoload, WooCommerce dependency check with admin notice, `dbDelta()` schema, `nawl_db_version` upgrades, HPOS and blocks compatibility declared, uninstall drops data only if the “delete data on uninstall” setting is on. **Acceptance:** activation creates all tables with indexes; re-activation changes nothing; site without WooCommerce shows a notice, no fatal. **Tests:** schema created, upgrade from v0 to v1, dependency notice.
- 3\. Roles and capabilities

  **Goal:** roles from section “Actors and roles”. **Files:** `src/Auth/Roles.php`, `src/Auth/Ownership.php`. **Requirements:** add roles on activation, remove on uninstall, `nawl_current_vendor_id()`, `nawl_user_owns( $type, $id )`, vendor redirected out of wp-admin. **Acceptance:** each role has exactly the listed capabilities. **Tests:** capability matrix, ownership helper true/false cases, wp-admin redirect.
- 4\. Block theme skeleton, tokens, RTL

  **Goal:** `nawl-theme` with the design tokens. **Files:** `theme.json`, `style.css`, `functions.php`, `templates/*.html`, `parts/header.html`, `parts/footer.html`, `patterns/*.php`. **Requirements:** tokens from the UI/UX table, logical CSS only, Arabic default + English, WooCommerce templates (shop, product, cart, checkout) styled. **Acceptance:** home, shop, product, cart pages look right in Arabic and English on 360 px and 1440 px widths; Lighthouse accessibility ≥ 90. **Tests:** theme.json validates; visual check screenshots in the PR.
- 5\. Vendor application and approval

  **Goal:** onboarding flow 1. **Files:** `src/Vendors/VendorRepository.php`, `src/Vendors/ApplicationController.php`, `src/Vendors/Documents.php`, `src/Admin/VendorsListTable.php`, `blocks/vendor-apply/`. **Requirements:** REST `POST /vendor/apply`, private document storage, rate limit, admin list with approve/reject/suspend + note, role switch on approval. **Acceptance:** a user applies, admin approves, user becomes vendor and gets an email; documents not reachable by direct URL. **Tests:** apply validation errors, duplicate application blocked, non-admin cannot approve, document URL returns 403.
- 6\. Store page and vendors directory

  **Goal:** public family store pages at `/f/{slug}` and the families list (`GET /vendors`, shown in search). **Files:** `src/Frontend/StoreRewrite.php`, `blocks/store-header/`, `blocks/vendor-grid/`, `blocks/vendor-card/`, `templates/store.html`. **Requirements:** rewrite rule + query var, only approved vendors visible, city filter, pagination, primed vendor data (no N+1). **Acceptance:** suspended store returns 404; directory query count stays flat from 10 to 50 vendors. **Tests:** rewrite resolves slug, 404 for pending/suspended, `GET /vendors` filters.
- 7\. Vendor product management

  **Goal:** vendors manage their own products from the dashboard. **Files:** `src/Products/VendorProductGuard.php`, `src/Products/Moderation.php`, `src/Dashboard/ProductsView.php`. **Requirements:** create/edit via `wc/v3/products` restricted to own products, new products `pending`, moderation queue for staff, image upload limits. **Acceptance:** vendor sees only own products; cannot publish without review; cannot edit another vendor’s product by changing the ID. **Tests:** REST ownership 403s, pending on create, moderator publish.
- 8\. Per-vendor shipping

  **Goal:** one shipping package and rate per vendor. **Files:** `src/Shipping/Packages.php`, `src/Shipping/VendorRateMethod.php`, `src/Shipping/ShippingController.php`. **Requirements:** `woocommerce_cart_shipping_packages` split, city-based fee, free-over threshold, local pickup, vendor edits rates via `/vendor/shipping`. **Acceptance:** cart with 3 vendors shows 3 shipping lines with each vendor’s fee for the chosen city. **Tests:** package split, free-over rule, unknown city falls back to vendor default.
- 9\. Order splitting and status sync

  **Goal:** flow 4. **Files:** `src/Orders/OrderSplitter.php`, `src/Orders/StatusSync.php`, `src/Orders/ShippedStatus.php`. **Requirements:** hook both checkouts, Action Scheduler job, idempotent, child totals match, stock reduced once, `wc-nawl-shipped` status, parent completes when all children complete, HPOS-safe APIs only. **Acceptance:** customer pays once; each vendor sees one child order; totals of children = parent. **Tests:** 1-vendor order not split, 3-vendor split, double run no duplicates, status sync both ways.
- 10\. Commission engine and ledger

  **Goal:** flow 5. **Files:** `src/Money/Halalas.php`, `src/Money/CommissionCalculator.php`, `src/Money/Ledger.php`, `src/Money/CommissionListener.php`, `src/Admin/Settings.php`. **Requirements:** global + per-vendor rate, `nawl_commission_rate` filter, VAT on commission, hold days, append-only ledger, nightly integrity check. **Acceptance:** for every completed child order, commission + VAT + vendor net = total to the halala. **Tests:** data-provider cases for rates and odd prices, earned only on completion, ledger never updated, integrity check flags a tampered row.
- 11\. Vendor dashboard: orders and earnings

  **Goal:** the vendor’s daily screen. **Files:** `blocks/vendor-dashboard/` (Interactivity API store), `src/Rest/VendorOrdersController.php`, `src/Rest/VendorLedgerController.php`. **Requirements:** overview (today’s orders, available balance), orders list with one-tap status change, ledger table, mobile bottom tabs. **Acceptance:** vendor ships and completes an order from a phone; balance updates after completion. **Tests:** REST permission and ownership on every route, allowed status transitions only.
- 12\. Refunds and cancellations

  **Goal:** flow 6. **Files:** `src/Money/RefundListener.php`. **Requirements:** partial and full refunds on child orders, proportional commission return, cancellation reverses pending commission. **Acceptance:** after a full refund, the vendor’s balance for that order is zero. **Tests:** partial refund math, refund after payout leaves a negative balance that blocks the next payout.
- 13\. Payouts

  **Goal:** flow 7. **Files:** `src/Payouts/PayoutService.php`, `src/Rest/PayoutsController.php`, `src/Admin/PayoutsListTable.php`. **Requirements:** minimum amount, available balance only, transaction + row lock, admin approve/reject/mark paid with reference, masked IBAN. **Acceptance:** vendor cannot request more than available; rejected payout restores the balance. **Tests:** two parallel requests, reject restores, non-admin cannot mark paid.
- 14\. Reviews and vendor rating

  **Goal:** trust signals. **Files:** `src/Reviews/VendorRating.php`. **Requirements:** verified-buyer reviews only, async recalculation of `rating_avg` / `rating_count`. **Acceptance:** rating on store page matches the average of approved reviews. **Tests:** recalculation after approve, unapprove and delete.
- 15\. Payment gateway in sandbox mode

  **Goal:** real card flow without real money. **Files:** gateway setup and config docs in `README.md`. **Requirements:** a Saudi gateway (Moyasar or Tap) in test mode with its published test cards; keys in `wp-config.php` constants, never in the repo. **Acceptance:** a multi-vendor order is paid with a test card and splits correctly. **Tests:** E2E checkout with a test card.
- 16\. Email notifications

  **Goal:** keep vendors and customers informed. **Files:** `src/Emails/*.php` (extending `WC_Email`), `templates/emails/*.php`. **Requirements:** vendor approved/rejected, new order for vendor, order shipped for customer, payout paid; sent through Action Scheduler; Arabic and English. **Acceptance:** each email appears in WooCommerce > Settings > Emails and can be turned off. **Tests:** email triggered once per event (captured with `tests_retrieve_phpmailer_instance()`).
- 17\. SEO and JSON-LD

  **Goal:** stores and products are found on Google. **Files:** `src/Seo/StoreSchema.php`, `src/Seo/Sitemaps.php`. **Requirements:** store pages in the core sitemap, `Organization`/`Store` JSON-LD on store pages without duplicating the SEO plugin’s graph, meta titles and descriptions per store, hreflang for AR/EN. **Acceptance:** Rich Results Test shows no errors for a store and a product page. **Tests:** schema output escaped with `wp_json_encode()`, one graph per page.
- 18\. E2E, security and performance pass

  **Goal:** release quality. **Files:** `tests/e2e/*.spec.ts`, `docs/security-review.md`. **Requirements:** Playwright flows from the testing section, full security checklist review, Query Monitor check of every main page, Lighthouse on mobile. **Acceptance:** all E2E green; no unescaped output, missing nonce or unprepared SQL left; home and store LCP < 2.5 s on the staging server. **Tests:** the E2E suite itself.
- 19\. Demo seeder and staging deploy

  **Goal:** a live demo for the CV. **Files:** `src/Cli/SeedCommand.php`, `.github/workflows/deploy-staging.yml`, `docs/deploy.md`. **Requirements:** `wp nawl seed` creates clearly fake demo vendors, products and orders; staging deploy on push to `main`; production deploy manual with your approval. **Acceptance:** staging URL shows a full marketplace with demo data; README has screenshots and the demo link. **Tests:** seeder runs twice without duplicates.

## Risks and open decisions

The biggest risk is the order split and money logic; it is built and tested before any polish work.

| Risk | Impact | Mitigation |
| --- | --- | --- |
| Order split breaks with a WooCommerce update | Wrong vendor orders | Only public WC APIs, integration tests in CI against latest WC, pin WC version in production |
| Rounding errors in commissions | Money mismatch | Integer halalas, per-line rounding rule, nightly ledger integrity check |
| Double payouts | Money loss | Debit on request, transaction + row lock, parallel-request test |
| Scope creep (launch version is about 1,140 hours, docs/estimate.md) | Late demo | Phase 2 list is frozen; P1 tasks drop before P0 tasks slip |
| Vendors find the dashboard hard on phones | Low adoption | Mobile-first design, test with 2–3 real families before launch |

**Open decisions**

- [ ] Name chosen: Nawl (نَوْل). A web search found no marketplace or brand like ours with this name; before a real launch, check the domain (nawl.sa / nawl.com) and the trademark register at the Saudi Authority for Intellectual Property (SAIP).
- [x] Which documents a vendor must upload: decided in ADR 0018 (per country, researched in docs/compliance/food-safety-by-country.md); each country’s list is confirmed with its authority before that country opens.
- [x] Default commission rate and payout hold days: 15% of products plus VAT on the commission, hold 2 days after receipt (ADR 0017).
- [x] Payment gateway: Moyasar first, Tap as the second implementation (ADR 0005); how families are paid out waits on the Moyasar contract (ADR 0004, docs/decisions-needed.md).
- [ ] Hosting: the Hostinger VPS for staging with fake data only; production in a Saudi region, options in docs/decisions-needed.md (ADR 0010).
- [ ] Confirm VAT and PDPL handling with an accountant and a legal advisor before a real launch.
