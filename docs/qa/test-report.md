# Test Report: Nawl design prototype, round 1 (23 December 2026)

**Verdict: passes the design exit criteria, with one accepted minor defect.** Tested against the [test plan](test-plan.md). The prototype is screens linked together with no backend, so this round says nothing yet about real payments, sign-in or messages.

## Results

| Suite | Round 1 (before fixes) | Round 2 (after fixes) |
|---|---|---|
| Journeys (flow tests) | 17 of 22 passed | 24 of 25 passed (3 journeys added in round 2); the one failure is D9, accepted |
| Accessibility, axe WCAG 2.2 AA, 110 screens | 9 serious violations on 9 screens | 0 violations |
| Arabic and RTL | all screens `lang="ar"` and `dir="rtl"`; no horizontal scroll at 360 px | same |
| Widths 320, 414, 1024, 1920 px | no horizontal scroll; no visible text cut | same |
| Links (1,052 links, 110 screens) | no broken link or asset; 3 screens with no way out | no broken link or asset; 0 screens with no way out |
| Performance, prototype photos as drawn | 9 of 11 pages over the weight budget; 6 with LCP over 2.5 s | not a product defect (D8) |
| Performance, photos resized as the budget requires | 11 of 11 inside budget (chat with fonts cached, as the budget assumes: 64 KB of 150); LCP 0.7 to 2.1 s; CLS ≤ 0.026 | |

Evidence: [evidence/](evidence/). Scripts: [qa/](../../qa/).

## Defect log

| ID | Severity | Where | Defect | Status |
|---|---|---|---|---|
| D1 | Major | Checkout, desktop checkout | Tabby and Tamara could be seen but not chosen; the instalment journey and the "payment pending" screen could not be reached (S004) | **Fixed**: choosing either opens "payment pending"; verified by S004 and S024 |
| D2 | Major | Category, home, 7 desktop pages | Search could not be reached: the category search icon went to the home page, and the search box on home and desktop did nothing (S005, S006) | **Fixed**: icon opens search; Enter in the box opens results; verified by S005, S006, S023 |
| D3 | Minor | Server error, maintenance, install prompt | "Try again", "Refresh", "Not now" and "Install" went nowhere: dead ends (S020) | **Fixed**: verified by S020 and S025 |
| D4 | Serious (WCAG 4.1.2) | 5 registration and reset screens, chat, states sheet | Labels on elements with no role, so screen readers ignore them (step indicator, "typing", loading) | **Fixed**: role added; axe clean |
| D5 | Serious (WCAG 4.1.2) | Add address | A button inside an element marked as an image, so screen readers can't reach it | **Fixed**: map label moved to its own element |
| D6 | Serious (WCAG 1.4.3) | 404 | Large "٤٠٤" at 1.18:1 contrast | **Fixed**: hidden from screen readers and darkened to the border colour |
| D7 | Minor (copy) | Admin commission, admin payouts | Internal references "(ADR 0004)" and "(ADR 0011)" shown to staff | **Fixed** |
| D8 | Info | Every page with photos | Prototype photos are 1,600 px wide for cards shown at 150 px | **Not a product defect**: with the budget's rule (resize every upload, `srcset`), every page passes. The build must keep Lighthouse CI with `budget.json` (performance budget section 5) |
| D9 | Minor | Nawl Guarantee | "Back" always returns to the product page, even when opened from checkout or the account (S019) | **Accepted** for the prototype (fixed links); in the build, "back" uses the browser history. Tracked in the test plan's coverage ledger for the build |
| D10 | Major | Sign-in | The sign-in screen asked for a 4-digit code while forgot-password, registration and bank change asked for 6 (found in senior review 2) | **Fixed**: 6 digits everywhere, one-time-code autofill; check G12 guards it; S011 and axe pass again |

## Triaged and closed as not defects

- Two "cut-off" titles (search, install): they are hidden headings for screen readers, clipped on purpose.
- Latin digits in IBANs, tracking numbers and the phone field: intended, so they can be copied and typed.
- Event names such as `view_item` on the admin "Ads and tracking" screen: technical labels for staff, intended.
- Controls under 24 px (text links inside sentences, radio buttons inside a larger label): axe's target-size rule (WCAG 2.5.8) passes on every screen.
- 10 screens with no link into them (payment failed, empty cart, 404, offline, sold out, pre-order and others): states the system shows when something happens, not pages a user navigates to.

## Not tested in this round

- Firefox and Safari (WebKit): their browser downloads are blocked in this environment. Run them on a machine that can install them before the build starts.
- Security headers, cookies, SEO tags, emails and WhatsApp: need a running server (staging, phase 7).
- Real people: no usability session with buyers or families yet. The journeys' feelings and pain points are still assumptions ([user-journeys.md](../user-journeys.md)).

## Exit criteria

| # | Criterion | Result |
|---|---|---|
| 1 | Every P0 journey passes | ✅ 13 of 13 |
| 2 | No critical or serious axe violation | ✅ 0 |
| 3 | No horizontal scroll at 320 to 414 px | ✅ |
| 4 | No broken link or asset; no dead end | ✅ |
| 5 | Inside the performance budget with images sized as required | ✅ 11 of 11 |
| 6 | Only minor defects left open, each with a decision | ✅ D9, accepted |
