# Test Plan: Nawl design prototype, round 1 (23 December 2026)

What is under test is the clickable prototype: 110 screens (53 buyer, 26 family dashboard, 22 admin, 6 wireframes, 3 component sheets) linked to each other, served from a local web server and driven in Chrome. There is no backend yet, so nothing here proves the real payment, sign-in or messages work; those checks are planned for staging in phase 7.

## Scope

**In scope:** every screen in `design/canvas-project`; the 25 journeys in [test-scenarios.csv](test-scenarios.csv); accessibility (WCAG 2.2 AA, automated); Arabic and right-to-left layout; phone and desktop widths; links between screens; page weight and loading speed against the [performance budget](../architecture/performance-budget.md).

**Out of scope for this round:** real payments, accounts, emails and WhatsApp messages (no backend); security headers, cookies and SEO tags (need a running server: staging); Firefox and Safari engines (their browser downloads are blocked in this environment); tests with real people.

## Risk-based priorities

P0 areas, where a failure means the marketplace can't do its job:

- Buying: home to product to cart to checkout to order placed, on phone and desktop, by Apple Pay and by Tabby or Tamara.
- Trust: report a problem and follow the case; ask the family; custom offers.
- Sign-in by code.
- Families: registration in 4 steps, shipping and printing an order, sending an offer, renewing a food document.
- Admin: reviewing family applications.

P1: search, forgot password, reviews, admin finance and payouts, error recovery, city landing page. P2: repeat orders, the guarantee page, the install prompt.

## Cadence

| Check | Frequency | Trigger |
|---|---|---|
| Flow tests, P0 journeys | Every change to a screen | Before the canvas is updated |
| Flow tests, all journeys | Weekly while design continues | |
| Accessibility (axe) on all screens | Every change to a screen | |
| RTL and widths (320, 360, 414, 1024, 1920) | Every change to a screen | Cheap |
| Link graph | Every change to navigation | |
| Performance against the budget | Before each phase sign-off | Expensive (throttled runs) |
| Firefox and WebKit | Before the build starts, on a machine that can install them | Blocked here |
| Report | End of each round | |

## Exit criteria (design sign-off)

1. Every P0 journey passes.
2. axe finds no critical or serious violation on any screen.
3. No horizontal scroll on phone widths 320 to 414 px.
4. No broken link or missing asset; no screen without a way out.
5. With images sized as the budget requires, every budgeted page is inside its weight, with LCP ≤ 2.5 s and CLS ≤ 0.1 on throttled 4G.
6. Open defects are Minor only, each with an owner's decision.

## Environment and data

- **Environment:** local static server for the prototype only. Nothing is sent anywhere; no real names, phone numbers or payments.
- **Network for performance:** 150 ms latency, 1.6 Mbps down, CPU slowed 4 times, phone 390 × 844 at 2×, desktop 1440 × 900.
- **Test data:** the sample families, products and amounts drawn in the screens (fictional).

## Coverage ledger

| Scenario | Priority | Automated? | Last verified |
|---|---|---|---|
| S001 to S025 ([test-scenarios.csv](test-scenarios.csv)) | 13 P0, 9 P1, 3 P2 | ✅ `qa/runner.py` (prototype) | 23 Dec 2026 |
| Real payment, sign-in, messages | P0 | ❌ needs staging (phase 7) | never |
| Firefox, Safari (WebKit) | P1 | ❌ not run | never |
| Usability with real buyers and families | P0 | ❌ manual, not run | never |
| "Back" returns to the previous page, not a fixed one (defect D9) | P2 | ❌ needs the build | never |

## Changelog

- 23 Dec 2026: first plan.
