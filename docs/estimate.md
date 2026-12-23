# Effort and cost estimate

What it takes to build everything designed so far, task by task, and what it would cost at Saudi market rates. Computed by [`scripts/estimate.py`](../scripts/estimate.py); change the hours or rates there and rerun.

## What changed in this round (design only, no code yet)

| Task | Change |
|---|---|
| T1 | Commission 15% of products plus VAT on it, in every screen and in admin (ADR 0017); checked by `scripts/check_commission.py` |
| T2 | Food documents for Saudi Arabia, the GCC and Egypt (ADR 0018); registration, product label, admin check, expiry reminders |
| T3 | Tabby and Tamara both offered in Saudi Arabia (ADR 0019); checkout, product pages, admin, failure states, API |
| T4 | Dashboard audit: 10 gaps closed (print, invoices, store profile, finance, buyers and PDPL, campaigns, support, waiting list, expiry); [dashboard-audit.md](dashboard-audit.md) |
| T5 | SEO rules, templates, structured data, city pages, admin SEO screen; one h1 on every page; [seo.md](seo.md) |
| T6 | Ads readiness: events, server-side conversions, consent switch, UTM, admin screen; [ads.md](ads.md) |
| T7 | 10,000-business walkthrough; a real date bug fixed (Eid pre-order after Eid); Hijri dates; review capacity (ADR 0020) |

## Workload

| | Hours | With 20% contingency | One developer (30 h/week) | Two developers |
|---|---|---|---|---|
| Everything (46 tasks) | 1,368 | 1,642 | 55 weeks | 27 weeks |
| **Launch version** (34 tasks) | 952 | 1,142 | 38 weeks | **19 weeks** |
| After launch (12 tasks) | 416 | 499 | 17 weeks | 8 weeks |

Tasks 35–46 (from the design review and the walkthroughs) add 448 hours of the total.

**Important:** the backlog's "Week" column (1–7) is the order of work, not a calendar. Seven weeks is not realistic for this scope; the launch version needs about 19 weeks with two developers, or about 38 weeks alone.

## Release plan

The owner's goals (a custom codebase for the portfolio, and a marketplace families use) are met in stages, each one usable on its own. Cutting scope saves little: the money core, onboarding and the guarantee cannot be cut.

| Release | What | Tasks | Hours | With 20% | One developer | Two developers |
|---|---|---|---|---|---|---|
| 1. Pilot | Riyadh only, invited families, the full money path, chat, disputes, food documents | 30 | 844 | 1,013 | 34 weeks | 17 weeks |
| 2. Public launch | Reviews, SEO, installable app (PWA), custom orders | 4 | 108 | 130 | 4 weeks | 2 weeks |
| 3. After launch | Instalments, ZATCA integration, ads, the rest | 12 | 416 | 499 | 17 weeks | 8 weeks |

Release 1 costs 75,975 to 192,470 SAR at the rates below. The pilot keeps every P0 task; the four tasks it leaves for release 2 are P1, and their screens stay hidden until then. If Nawl is VAT-registered for the pilot, the first part of task 39 (compliant commission invoices with a QR code) moves into release 1. The one lever that halves the time is a second developer; with one developer, release 1 is about 34 weeks.

## Cost

Three rates, from public figures for Saudi Arabia (1 USD = 3.75 SAR):

| Scenario | Rate | Everything | Launch version | After launch |
|---|---|---|---|---|
| Employee cost | 75 SAR/h | 123,150 SAR | 85,650 SAR | 37,425 SAR |
| Saudi agency median | 140 SAR/h | 229,880 SAR | 159,880 SAR | 69,860 SAR |
| Senior freelancer | 190 SAR/h | 311,980 SAR | 216,980 SAR | 94,810 SAR |

- Employee cost: SalaryExpert puts a WordPress developer in Riyadh at about 155,716 SAR a year, about 75 SAR an hour (before benefits, equipment and management).
- Agency: GoodFirms lists a median of $37 an hour for WordPress companies in Riyadh.
- Senior freelancer or larger agency: Clutch shows $50–99 an hour for featured WordPress firms serving Saudi Arabia; Upwork shows Saudi WooCommerce freelancers around $40 an hour.

Not included: design (done), monthly running costs (hosting, WhatsApp and SMS messages, gateway, Tabby and Tamara fees, e-invoicing provider), legal review, photography, ads budget. These need quotes.

## Tasks

| # | Task | Priority | Hours | Phase |
|---|---|---|---|---|
| 1 | Repo, wp-env, tooling and CI | P0 | 16 | Launch |
| 2 | `nawl-core` bootstrap and DB schema v1 | P0 | 24 | Launch |
| 3 | Roles and capabilities | P0 | 12 | Launch |
| 4 | Block theme skeleton, tokens, RTL | P0 | 40 | Launch |
| 5 | Vendor application and approval | P0 | 32 | Launch |
| 6 | Store page and vendors directory | P0 | 24 | Launch |
| 7 | Vendor product management | P0 | 48 | Launch |
| 8 | Per-vendor shipping | P0 | 24 | Launch |
| 9 | Order splitting and status sync | P0 | 40 | Launch |
| 10 | Commission engine and ledger | P0 | 40 | Launch |
| 11 | Vendor dashboard: orders and earnings | P0 | 40 | Launch |
| 12 | Refunds and cancellations | P1 | 32 | Launch |
| 13 | Payouts | P1 | 32 | Launch |
| 14 | Reviews and vendor rating | P1 | 20 | Launch |
| 15 | Payment gateway in sandbox mode | P1 | 32 | Launch |
| 16 | Email templates (sent through task 20) | P1 | 16 | Launch |
| 17 | SEO and JSON-LD | P1 | 24 | Launch |
| 18 | E2E, security and performance pass | P0 | 48 | Launch |
| 19 | Demo seeder and staging deploy | P1 | 16 | Launch |
| 20 | Notification service: in-app, email, WhatsApp | P0 | 40 | Launch |
| 21 | Buyer–vendor chat | P1 | 48 | Launch |
| 22 | Payment webhooks and reconciliation | P0 | 32 | Launch |
| 23 | Outbound webhooks | P2 | 16 | After launch |
| 24 | Journey features: delivers-to-city filter, report a problem, follow and reorder, earnings calculator | P1 | 32 | Launch |
| 25 | PWA: web app manifest, service worker, install prompt, offline page | P1 | 24 | Launch |
| 26 | Web push notifications for the installed app | P2 | 16 | After launch |
| 27 | Money in integer minor units with currency (ADR 0003) | P0 | 12 | Launch |
| 28 | Country configuration module (ADR 0011) | P1 | 16 | Launch |
| 29 | Security hardening: staff 2FA, OTP limits, IBAN-change payout hold | P0 | 24 | Launch |
| 30 | Audit log for money, roles and moderation | P0 | 16 | Launch |
| 31 | Lighthouse CI and performance budget checks | P1 | 8 | Launch |
| 32 | Returns and disputes flow | P1 | 40 | Launch |
| 33 | Privacy: data export and erase, retention jobs, cookie consent | P1 | 24 | Launch |
| 34 | Vacation mode, preparation time and weekly stock | P1 | 12 | Launch |
| 35 | Custom orders: requests and offers in the chat (ADR 0014) | P1 | 40 | Launch |
| 36 | Launch rules (ADR 0015): parcel types and same-city chilled food, company invoices and vendor VAT number, relative payout accounts, helper accounts | P1 | 40 | After launch |
| 37 | Instalments: Tabby and Tamara, server-side confirmation, refunds (ADR 0019) | P1 | 48 | After launch |
| 38 | National Address API: short address lookup with manual fallback | P1 | 16 | After launch |
| 39 | ZATCA e-invoicing for commission invoices, retry queue | P1 | 48 | After launch |
| 40 | Stock alerts, pre-orders, quantity tiers, repeat reminders (ADR 0016) | P1 | 40 | After launch |
| 41 | Family coupons, Excel product import, pickup point, size-based shipping, voice notes, dispute video (ADR 0016) | P2 | 64 | After launch |
| 42 | Food documents, expiry job and product labels (ADR 0018) | P1 | 24 | Launch |
| 43 | Admin finance reconciliation, buyers and PDPL requests, campaigns, support inbox | P1 | 56 | After launch |
| 44 | Ads: consent manager, tags, server-side events, UTM builder (docs/ads.md) | P2 | 32 | After launch |
| 45 | Family print screen, invoices and documents page, store profile | P1 | 24 | After launch |
| 46 | Trusted-family publishing and Hijri date helper (ADR 0020) | P1 | 16 | After launch |

## Sources

- [SalaryExpert: WordPress developer salary, Riyadh](https://www.salaryexpert.com/salary/job/developer-wordpress/saudi-arabia/riyadh)
- [GoodFirms: WordPress companies in Riyadh](https://www.goodfirms.co/companies/web-development-agency/wordpress/riyadh)
- [Clutch: WordPress developers in Saudi Arabia](https://clutch.co/sa/developers/wordpress)
- [Upwork: freelancers in Saudi Arabia](https://www.upwork.com/hire/wix-freelancers/sa/)
