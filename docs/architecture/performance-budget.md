# Performance budget

Phase 5. The budget is a set of numbers that CI checks on every pull request. A change that breaks one is either fixed or justified in the PR.

Target device and network: a mid-range Android phone on 4G in Saudi Arabia. Most buyers and almost all families use phones (see [user-journeys.md](../user-journeys.md)).

## 1. User-facing targets (field data, 75th percentile, mobile)

| Metric | Budget | Why |
|---|---|---|
| Largest Contentful Paint (LCP) | ≤ 2.5 s | Google's "good" threshold; the product photo or hero is the LCP element |
| Interaction to Next Paint (INP) | ≤ 200 ms | Filters, add to cart, chat send must feel instant |
| Cumulative Layout Shift (CLS) | ≤ 0.1 | Every image has width and height; fonts use matched fallbacks |
| Time to First Byte (TTFB), cached page | ≤ 0.8 s | Includes network; server part ≤ 200 ms |

Measured with the `web-vitals` library sending to our own endpoint (no third-party analytics at launch), plus Lighthouse CI in the lab.

## 2. Page weight per page type (transferred, compressed)

| Page | HTML | CSS | JS | Fonts | Images above the fold | Total first load |
|---|---|---|---|---|---|---|
| Home | 40 KB | 40 KB | 60 KB | 110 KB | 180 KB | ≤ 450 KB |
| Category | 40 KB | 40 KB | 70 KB | cached | 160 KB (4 cards) | ≤ 350 KB |
| Product | 35 KB | 40 KB | 70 KB | cached | 120 KB (main photo) | ≤ 300 KB |
| Cart / checkout | 30 KB | 40 KB | 90 KB + gateway SDK | cached | 30 KB | ≤ 250 KB + SDK |
| Chat | 20 KB | 40 KB | 60 KB | cached | 0 | ≤ 150 KB |
| Vendor dashboard pages | 30 KB | 40 KB | 120 KB | cached | 40 KB | ≤ 300 KB |

Rules behind the numbers:

- **JavaScript:** Interactivity API and small view scripts only; no jQuery, no React bundle on the storefront. Scripts load per block and per page.
- **Fonts:** two families (IBM Plex Sans Arabic 400/500/600, Noto Naskh Arabic 700 for headings, Arabic subset only), self-hosted WOFF2, Arabic and Latin subsets split with `unicode-range`, `font-display: swap`, the body font preloaded. Total ≤ 110 KB.
- **Images:** WebP (AVIF where the server supports it), `srcset` with 360, 540, 720 and 1080 px widths; product card ≤ 40 KB at 2×, main product photo ≤ 120 KB; `fetchpriority="high"` on the LCP image, `loading="lazy"` for the rest. Vendors upload from phones, so the server re-encodes and resizes every upload.
- **Third parties:** a short, fixed list (section 2a). No chat widgets, tag managers or social embeds.

## 2a. Third-party scripts (fixed list)

Updated after ADR 0019 (Tabby and Tamara) and [ads.md](../ads.md). Any script not on this list fails review. The same domains are the only extra ones allowed in the Content Security Policy (threat model A4).

| Script | Domain | Pages | Loads when | Budget (JS, compressed) |
|---|---|---|---|---|
| Payment gateway form (Moyasar; Tap as fallback) | gateway domain set at onboarding | Checkout payment step only | On the payment step | counted in "gateway SDK" |
| Tabby promo and card | `checkout.tabby.sa` (Saudi merchants) | Product, cart, checkout | After the page is idle; the box keeps its height so nothing shifts | ≤ 30 KB |
| Tamara widget | `cdn.tamara.co` | Product, cart, checkout | `defer`, after the page is idle; the box keeps its height | ≤ 30 KB |
| Meta pixel | `connect.facebook.net` | Storefront pages only | Only after ads consent (the visitor turns on "Ads" in the cookie banner), then when idle | ≤ 40 KB together for all four ad tags |
| Snap pixel | `sc-static.net` | Storefront pages only | Same | (in the 40 KB above) |
| TikTok pixel | `analytics.tiktok.com` | Storefront pages only | Same | (in the 40 KB above) |
| Google tag | `www.googletagmanager.com` | Storefront pages only | Same | (in the 40 KB above) |

Rules:

- **No tag manager.** The four ad tags load through Nawl's own small loader (≤ 2 KB) after consent. A tag manager would add weight and need a looser security policy.
- **Ad tags never load** on the checkout payment step, sign-in, account, the family dashboard or admin. Payment pages keep only the gateway and instalment scripts, with an inventory of every script on them.
- **Purchase is counted from the server** (Conversions API, Events API, Measurement Protocol), so browser tags can be slow or blocked without losing sales data.
- Instalment widgets show only when the price is inside the provider's limits; if their script fails, the product page still works and the checkout still lists the method from the server.
- Lighthouse CI runs each budgeted page twice: with the default (no consent) and with ads consent on. Both must stay inside the page totals in section 2, plus the third-party budget above.

## 2b. Pages that change with the buyer's city

Home and category pages show what delivers to the buyer's city, and they are page-cached. To keep one buyer from seeing another city's products:

- The cached HTML is city-neutral (all products, the city filter off). The city part ("delivers to Riyadh", the filtered grid) is filled by one REST call after load, cached per city in Redis.
- City-specific pages that must be indexed have the city in the URL (`/{city}/{category}`), so each URL is one cache entry and one canonical page.
- The page cache never varies on a cookie.

## 3. Server budgets (95th percentile)

| Request | Budget | Notes |
|---|---|---|
| Anonymous page from page cache | ≤ 50 ms | Nginx FastCGI cache or equivalent |
| Uncached product or category page | ≤ 400 ms | Object cache warm |
| Cart, checkout, account (never page-cached) | ≤ 600 ms | |
| REST read (`nawl/v1`) | ≤ 200 ms | |
| Chat poll with nothing new | ≤ 60 ms and ≤ 1 KB | `?after=<last_id>`, 204 when nothing changed. Reachable only if answered **before WordPress and WooCommerce load**: a must-use plugin catches the poll route on `muplugins_loaded`, checks a short-lived signed poll token and the conversation's message counter in Redis, and exits; only when something changed does the full REST route run. A normal REST request loads every plugin and cannot meet 60 ms or 3 queries |
| Payment webhook acknowledgement | ≤ 300 ms (gateway limit 2 s) | Verify, store, enqueue, return 200 |
| Order split job after payment | ≤ 5 s from webhook | Action Scheduler; buyer sees "paid" immediately |
| Action Scheduler queue lag | ≤ 60 s | Real cron every minute, not page-load cron |

### Database query budget per request

| Page | Max queries | Max single query |
|---|---|---|
| Home, category, product | 40 | 50 ms |
| Cart, checkout | 60 | 50 ms |
| Vendor dashboard page | 50 | 50 ms |
| REST endpoint | 20 | 30 ms |
| Chat poll | 3 | 10 ms |

No query count may grow with the number of items on a page (no N+1). Vendor data for a product grid is primed in one query; every list is paginated (REST `per_page` ≤ 50).

### Required indexes (in addition to primary keys)

| Table | Index | Used by |
|---|---|---|
| `nawl_messages` | `(conversation_id, id)` | Chat thread and `after` polling |
| `nawl_conversations` | `(buyer_id, last_message_at)`, `(vendor_id, last_message_at)` | Inbox lists |
| `nawl_notifications` | `(user_id, read_at, id)` | Bell counter and list |
| `nawl_webhook_events` | unique `(provider, event_id)` | Idempotency |
| `nawl_ledger` | `(vendor_id, id)` (already in the design) | Balance and statement |
| `nawl_vendor_shipping` | unique `(vendor_id, city)` (already in the design) | Cart shipping per family |
| `nawl_vendor_shipping` | `(city, vendor_id)` | "Delivers to your city" filter |
| `nawl_vendors` | `(status, city)` (replaces the separate `status` and `city` indexes) | Approved families by city, admin lists |

## 4. Capacity at launch (planning numbers)

Assumptions, to be replaced by real data after launch: 200 active families, 5,000 products, 20,000 visits a day, peak 10× average in the evening and before Eid.

| Load | Estimate | Plan |
|---|---|---|
| Page views at peak | ~25 per second | Page cache absorbs anonymous traffic |
| Open chats at peak | 300 | 300 ÷ 10 s = 30 polls/s while open, far fewer in the background (60 s). At 60 ms each that is 1.8 CPU-seconds every second: most of a 2-vCPU server. So the poll must take the early exit above (target ≤ 10 ms, about 0.3 CPU), the interval backs off to 30 s after 2 minutes with no new message, and production starts at 4 vCPU until k6 numbers say otherwise |
| Orders at peak | 2 per minute | Order split and notifications are background jobs |

When open chats pass about 1,000 at once, move chat delivery to a push channel (see ADR 0006). The REST contract stays the same.

## 5. How it is enforced

| Check | Tool | When |
|---|---|---|
| Lab Core Web Vitals and page weight | Lighthouse CI with `budget.json` on home, category, product, cart | Every PR |
| Query count and slow queries | Query Monitor locally; an integration test asserts the query count of key pages | Every PR |
| Server timing | `Server-Timing` header in staging; k6 scenarios for browse, checkout and chat polling | Before each release |
| Field data | `web-vitals` beacon to our endpoint, weekly p75 report | After launch |
| Image size | Upload pipeline rejects nothing but always resizes; CI fails if a theme asset image > 150 KB | Every PR |

## 6. Hosting baseline

PHP 8.2+ with OPcache, PHP-FPM, Nginx with HTTP/2 or HTTP/3 and Brotli, MySQL 8, Redis for the object cache, real cron for Action Scheduler, server in Saudi Arabia (ADR 0010) for low latency and data residency.
