# Design review: phases 1 to 5

A senior review of everything designed before code: brand, journeys, sitemap, screens, system design, API and architecture. Each finding says what was wrong, why it matters and what changed. Date: 2026-12-22.

## Summary

| Area | Findings | Fixed now | Still open |
|---|---|---|---|
| Buyer journey and screens | 9 | 9 | 0 |
| Family (vendor) screens | 5 | 5 | 0 |
| Admin screens | 3 | 3 | 0 |
| Consistency between docs and screens | 4 | 4 | 0 |
| Accessibility and states | 3 | 3 | 0 |
| Product and business | 6 | 0 | 6 (need a decision) |

## 1. Buyer journey and screens

| # | Finding | Why it matters | Change |
|---|---|---|---|
| B1 | Checkout went straight to tracking; there was no order confirmation | The buyer did not see that the order reached each family, or what happens next | New **Order placed** screen with per-family next steps and dates |
| B2 | "My orders" in the account opened one order's tracking; there was no orders list | Buyers with more than one order could not find them | New **My orders** (current and previous, track, cancel, rate, reorder) on mobile and desktop |
| B3 | Most account rows linked back to the account screen; 21 screens had no way in | A clickable prototype could not be tested with real people | Every account row, cart, tracking and store link now opens its screen; link audit shows no broken links |
| B4 | Nothing let the buyer confirm receipt, and the system design let the family mark its own order completed | The family could release its own money; the 48-hour report window had no start | Buyer taps **I received it**, or the order auto-completes 5 days after shipping; the family cannot complete it (system design flow 4) |
| B5 | Trust was spread in small notes | Buyers hesitate at product, checkout and chat; "is it safe?" is the first question | One **Nawl Guarantee** page and one repeated line at product, checkout, order placed and chat |
| B6 | Checkout had a two-step bar with one step and three payment cards before the address | Extra reading before paying | **One-page checkout**: address, delivery date per family, gift option, Apple Pay pre-selected, guarantee, one Apple Pay button |
| B7 | Custom work ("40 pieces for my sister's engagement") had no path except free text | The deal and the money move to WhatsApp and bank transfer: no protection, no commission | **Custom request** form and **offer card** in chat, paid through the normal checkout (ADR 0014, task 35) |
| B8 | No first-open screen; the city was assumed | Products that do not reach the buyer's city are the first disappointment | **Welcome** screen: three promises and "Where do we deliver?" |
| B9 | Screens listed in the sitemap were missing: password sign-in, forgot password, add address, delete account, no results, server error, maintenance, help, cancel | Developers would invent them during the build | All drawn, with error states |

## 2. Family screens

| # | Finding | Change |
|---|---|---|
| V1 | The bottom tabs pointed to single screens ("Orders" opened one order, "Messages" opened the buyer's chat) | Tabs now open Orders, Products and the family's Messages list |
| V2 | Registration had only step 2 of 4 | Steps 1 (account and OTP), 3 (IBAN) and 4 (review and submit) drawn |
| V3 | No screen to change the bank account, though the threat model requires an OTP and a 72-hour payout hold | **Change bank account** screen with OTP and the 72-hour hold |
| V4 | Cancellation and return requests were in the sitemap only | **Cancellation and return requests** list with reply deadlines |
| V5 | The family had no way to price custom work | **Custom offer** button and sheet in the family chat; net after commission (15%, ADR 0017) |

## 3. Admin screens

| # | Finding | Change |
|---|---|---|
| A1 | Sitemap pages without screens: Families, Orders, Categories and cities, Home banners, Payment gateway | All five drawn |
| A2 | The admin menu pointed "Families" and "Categories" to other screens | One menu for all 16 admin screens, every item opens its own screen |
| A3 | Payment gateway keys could be read as editable fields | Keys are never shown; secrets stay in server variables; rotation is logged; switching to live needs two people |

## 4. Consistency between documents and screens

| # | Finding | Change |
|---|---|---|
| C1 | Payout hold: system design said 7 days by default; screens said money is released 48 hours after receipt | Hold default is 2 days from completion (the 48-hour report window); an open dispute keeps it held |
| C2 | Registration copy said "we pay you every week", but payouts are requested by the family (flow 7) | Copy now says money becomes available 48 hours after receipt and the family requests it |
| C3 | Bank change hold: 72 hours in the threat model and API, 24 hours in a draft screen | 72 hours everywhere |
| C4 | The commission rate appeared as a number in a draft offer screen while it is still an open decision | Placeholder everywhere until it is decided |

## 5. Accessibility and states

| # | Finding | Change |
|---|---|---|
| X1 | No keyboard focus style | 3 px focus ring in `--nila` on links, buttons and fields (7.9:1 against the background) |
| X2 | Loading, toasts, confirm dialogs and field errors were described in words only | **States** board: skeletons, chat loading, toasts with undo, busy and disabled buttons, field errors with icon and text, confirm dialog, bottom sheet, offline banner, empty states |
| X3 | Contrast was never measured | `scripts/contrast.py` checks every text pair; all pass WCAG AA (lowest: secondary text on sand, 4.53:1, so it is not used for body text) |

## 6. Product and business decisions still open

These cannot be settled by design. They block launch, not the start of code.

1. ~~**Commission rate.**~~ Decided: 15% of products plus VAT on the commission (ADR 0017).
2. ~~**The five sitemap questions:**~~ All decided (ADR 0016, ADR 0018). English at launch, guest checkout, launch cities, coupons, food-safety documents for families selling food.
3. **ADR 0004** (payouts through the gateway) and **ADR 0010** (hosting in Saudi Arabia) are still proposed.
4. **Testing with people:** a simulated walkthrough with 10 fictional businesses is in [simulated-test.md](simulated-test.md); it does not replace real tests. Run the clickable prototype with 3–4 families and 3–4 buyers before task 7; the custom-offer flow and the one-page checkout are the first to test.
5. **Real photos:** the Unsplash photos are samples; launch needs the families' own product photos.
6. **Auto-complete after 5 days:** families ship themselves without tracking integration, so 5 days is an assumption to check with the first families.

## What a developer can rely on now

- Every page in [sitemap.md](sitemap.md) has a screen in [ui-screens.md](ui-screens.md), with states.
- Every API the screens need is in [api/openapi.yaml](api/openapi.yaml) (39 paths, valid OpenAPI 3.1).
- Every money rule shown to users matches [system-design.md](system-design.md) flows 4–7.
- Backlog: 41 tasks over 7 weeks. (Later: 46 tasks; the weeks are the order of work, not a calendar. See [estimate.md](estimate.md).)
