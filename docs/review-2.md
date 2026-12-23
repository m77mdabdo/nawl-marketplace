# Senior review 2: speed, quality and fit (23 December 2026)

A second end-to-end review of the whole design, after phase 6, read as a senior engineer would before signing the build off. It checks three things: **speed** (will it stay fast under load), **quality** (is the money right, is it secure, do the documents agree), and **fit** (does it suit the buyers and families, and the person building it). Only problems found in the documents themselves are listed; each has its evidence and what was done.

**Result:** 12 problems, 2 of them critical, both in the money path. 11 are fixed in the documents. 3 need the owner's decision. None of the 12 was caught by the earlier reviews or the automated checks, because each sat where two documents met; `scripts/check_consistency.py` now checks all of them (G11).

## Findings

| # | Severity | Area | Problem (as the documents stood) | Fix | Status |
|---|---|---|---|---|---|
| R1 | Critical | Money | On completion the ledger credited the family `+gross` only, while `vendor_net = gross + shipping − commission − VAT`: every order would have kept the family's shipping fee | `sale_credit` = gross + shipping | Fixed (system design, flow 5) |
| R2 | Critical | Money, security | The family API accepted `completed` (`PATCH /vendor/orders/{id}`), while the flow says only the buyer or the 5-day timer completes an order. A family could release its own money before delivery and bypass the Nawl Guarantee | API accepts `shipped` only; threat L5 added | Fixed (system design, OpenAPI, threat model) |
| R3 | Serious | Money | "An open dispute keeps the rows held", but the ledger is append-only and `available_at` is set when the rows are written: there was no way to hold them | New `ledger_holds` table; available balance = available rows minus active holds | Fixed (data model, flow 5) |
| R4 | Serious | Money | Only payouts locked the vendor row. Two sale jobs finishing together could both read the same last `balance_after` and write a wrong balance | One `Ledger::append()` with a row lock for every ledger write; threat L1 widened | Fixed |
| R5 | Serious | Speed | Chat poll budget: 60 ms and 3 queries through a normal REST request, which loads WordPress, WooCommerce and every plugin. At the planned 300 open chats that is 1.8 CPU-seconds every second, most of the 2-vCPU server asked for in the hosting quote | Poll answered before WordPress loads (must-use plugin + Redis counter, target 10 ms); back-off to 30 s when idle; quote raised to 4 vCPU until load tests | Fixed (performance budget, decisions-needed) |
| R6 | Serious | Speed, SEO | Home and category pages show what delivers to the buyer's city, and they are page-cached: one buyer's city would be served to the next, and search engines would see a different page from buyers | Cached HTML is city-neutral; the city part loads after; city content is indexed only at `/{city}/{category}` | Fixed (performance budget 2b, SEO S6b) |
| R7 | Serious | Compliance | VAT on commission was always charged, and ZATCA invoicing was "Phase 2, later". If Nawl is VAT-registered, ZATCA's phase 1 (compliant electronic invoices) applies from the first invoice; if it is not registered, it must not add VAT | VAT tied to a registration setting; phase 1 from the first invoice when registered | Fixed in text; **owner decision** (decisions-needed §3) |
| R8 | Serious | Security | Sign-in code: 4 digits, 5 tries per code, 5 codes an hour, no daily cap: about 600 guesses a day, 6% of all codes. The same code protects the bank-account change | Daily cap of 10 codes and a 24-hour lock after 15 wrong tries | Partly fixed; **6 digits is an owner decision** (4 screens change) |
| R9 | Serious | Quality | The UI section of the system design still had the first palette (`#C2552D` accent, `#FBF7F0` background), old URLs (`/shop`, `/store/{slug}`, `/product/{slug}`, `/become-a-vendor`) and no display font: a developer would build the wrong theme and routes | Tokens from `brand/tokens.json`; URLs from the sitemap and SEO rules; fonts from the brand book | Fixed |
| R10 | Moderate | Quality | Stale statements that contradict later decisions: money as `DECIMAL(12,2)`; "MVP (6 weeks)" with disputes and vacation mode listed as phase 2; payouts "transferred outside the system" (ADR 0004 says the gateway pays); "one gateway" (ADR 0019 adds two) | Rewritten to match the ADRs and the estimate | Fixed |
| R11 | Moderate | Fit (buyers) | Task 24 (report a problem, delivers-to-city filter, earnings calculator) was outside the launch version, though the main journeys and the QA'd screens depend on it | Moved into the launch version: 34 tasks, 952 h, 1,142 h with contingency | Fixed (estimate) |
| R12 | Minor | Quality | UI screens page said 61 screens; there are 110 | Corrected | Fixed |

## Owner decisions

1. **Sign-in code length (R8).** Recommendation: 6 digits; guessing becomes 100 times harder (1 in 1,000,000 instead of 1 in 10,000) for two more digits to type. Changes 4 screens (sign-in, forgot password, registration step 1, bank change).
2. **VAT registration at launch (R7).** Decides whether families keep 82.75 or 85.00 SAR of a 100 SAR sale, and whether ZATCA invoicing moves into the launch version. With an accountant.
3. **Which goal leads (fit for the builder).** The launch version is about 38 weeks for one developer at 30 hours a week (19 weeks for two). The design serves two goals at once: a custom codebase for the portfolio, and a marketplace real families use soon. Scope cuts inside this architecture save little: moving eight launch tasks out (reviews, SEO, PWA, country module, disputes, privacy tools, vacation mode, custom orders) saves 200 of 952 hours, about a fifth, and two of them (disputes, privacy tools) cannot go without breaking the guarantee or the law. The two real levers are a second developer, or a smaller first release for a pilot group of families in Riyadh. Neither is a design question.

## Checked and found sound

Order split per family with idempotent jobs; money in integer minor units with a currency; webhooks verified per provider with the payment fetched from the provider; ownership on every route; private documents; chat masking; the page-weight budget (proven in QA with resized images); RTL and accessibility of the screens (0 axe violations).
