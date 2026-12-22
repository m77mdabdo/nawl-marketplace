# Simulated walkthrough: 10,000 home businesses

**What this is:** the same rule-based method as the [1,000-business run](simulated-test-1000.md), scaled to 10,000 fictional businesses with [`scripts/sim10000.py`](../scripts/sim10000.py) (seed 20261223), after the 15% commission (ADR 0017), food documents (ADR 0018), Tabby and Tamara (ADR 0019), the dashboard fixes, SEO and ads. Rows: [simulated-test-10000.csv](simulated-test-10000.csv).

**What this is not:** real users, real traffic or a load test. Category, city and need weights are assumptions. It checks that the design has a path for each case, and it estimates staff load.

## Headline

| | Round 1 | Round 2 |
|---|---|---|
| Businesses | 10,000 | 10,000 |
| In a launch city | 6,443 | 6,443 |
| Can register and sell at launch | 5,508 | 5,508 |
| ...with no gap | 4,327 | **5,508** |
| Businesses hitting a gap | 1,181 | **0** |

The 4,492 that cannot sell are out of scope by decision: outside the launch cities (3,557, waiting list), home services (526), digital products (398) and licensed cosmetics (511).

## Round 1 gaps and fixes

| Gap | Businesses | Fix |
|---|---|---|
| deposit | 622 | Decided: no split deposits; full prepayment or Tabby/Tamara (ADR 0020) |
| wholesale | 485 | Decided: out of scope at launch; tiers and custom offers (ADR 0020) |
| hijri_dates | 412 | Seasonal dates show Hijri beside Gregorian, computed not typed (ADR 0020) |
| seasonal_preorder_dates | 411 | Real bug: the Eid pre-order example shipped after Eid (Eid al-Fitr 1448 is 9 March 2027). Fixed to 28 Feb / 4 Mar (21 / 25 Ramadan) and a design check now verifies every date pair |

## Staff load at this scale

See the capacity table in [ADR 0020](architecture/adr/0020-deposits-wholesale-hijri-and-review-capacity.md): about one reviewer for family applications and one to two for products once trusted families publish low-risk products directly.

## Round 2: every item

| Item | Businesses | Result | How the design handles it | Where |
|---|---|---|---|---|
| city | 3,557 | ⛔ out of scope | Outside launch cities: waiting list | Register |
| services | 526 | ⛔ out of scope | Out of scope at launch (ADR 0016) | — |
| licence | 511 | ⛔ out of scope | Licensed product, not accepted at launch | Register |
| digital | 398 | ⛔ out of scope | Out of scope at launch (ADR 0016) | — |
| helper | 944 | ⚠️ limit by decision | Helper accounts are P2 | VSettings |
| personalise | 653 | ⚠️ limit by decision | Through a custom request only | Chat |
| deposit | 622 | ⚠️ limit by decision | No split deposit; full prepayment or Tabby/Tamara instalments (ADR 0020) | VOffer |
| b2b_invoice | 572 | ⚠️ limit by decision | Tax invoice only from VAT-registered families | Checkout |
| english | 529 | ⚠️ limit by decision | Arabic only at launch (ADR 0016) | All |
| wholesale | 485 | ⚠️ limit by decision | Out of scope at launch; bulk handled by quantity tiers and custom offers (ADR 0020) | — |
| gcc_buyers | 450 | ⚠️ limit by decision | One install per country (ADR 0011) | Architecture |
| subscription | 426 | ⚠️ limit by decision | Weekly reminder, no automatic charge (ADR 0016) | RepeatOrder |
| cod | 160 | ⚠️ limit by decision | No cash on delivery by decision | Checkout |
| chilled | 148 | ⚠️ limit by decision | Same city only (ADR 0015) | VProduct |
| bnpl_refund | 134 | ⚠️ limit by decision | Refund goes through the BNPL provider; timing is theirs | Policy |
| multi_city | 117 | ⚠️ limit by decision | One city per store at launch | VSettings |
| email_bounce | 1,375 | ✅ works | WhatsApp and in-app carry the message | NotifSettings |
| address_api_down | 1,346 | ✅ works | Manual address, checked later | IntegrationStates |
| gateway_partial | 1,343 | ✅ works | Hide failed method, keep others | IntegrationStates |
| whatsapp_fail | 1,336 | ✅ works | SMS fallback for important messages | IntegrationStates |
| double_charge | 1,321 | ✅ works | Automatic refund of the duplicate (ADR 0005) | PaymentPending |
| webhook_delay | 1,319 | ✅ works | Payment pending screen, no double charge | PaymentPending |
| peak_traffic | 1,296 | ✅ works | Performance budget and caching (Ramadan peak) | performance-budget.md |
| otp_delay | 1,287 | ✅ works | Resend by WhatsApp or voice call | IntegrationStates |
| zatca_invoice_fail | 1,286 | ✅ works | Retry queue; payout not blocked | IntegrationStates |
| tracking_stale | 1,281 | ✅ works | Auto-ask the family, Nawl steps in after 24 h | IntegrationStates |
| courier_rejects | 1,275 | ✅ works | Repack and resend, deliver yourself, or cancel with full refund | IntegrationStates |
| gift | 1,150 | ✅ works | Gift message, hidden prices | Checkout |
| variants | 1,130 | ✅ works | Product options | VProduct |
| vacation | 1,030 | ✅ works | Vacation mode | VSettings |
| large_text_owner | 989 | ✅ works | Large text tested | States |
| voice_owner | 984 | ✅ works | Voice notes | VChat |
| relative_bank | 975 | ✅ works | First-degree relative with proof | VReg3 |
| coupon | 959 | ✅ works | Family discount codes; cart code field | VCoupons, Cart |
| commission_invoice_need | 929 | ✅ works | Invoices and statement | VInvoices |
| accessibility_buyer | 916 | ✅ works | AA design; needs a screen-reader test | States |
| long_prep | 837 | ✅ works | Up to 14 days, longer by offer | VProduct, VOffer |
| custom | 831 | ✅ works | Custom request and offer | Chat, VOffer |
| bnpl | 828 | ✅ works | Instalments through one BNPL provider | Checkout, APayments |
| notify_me | 798 | ✅ works | Sold out + notify me (ADR 0016) | ProductSoldOut |
| link_in_bio | 648 | ✅ works | Store link /s/handle to share on Instagram and Snapchat | VStoreProfile |
| food_label | 584 | ✅ works | Printed label with ingredients, allergens, dates, licence number | VPrint |
| food_documents | 563 | ✅ works | Health certificate and productive-family registration (ADR 0018) | Register, AApplications |
| bulk_upload | 547 | ✅ works | Excel template upload with row errors | VBulk |
| tamara_or_tabby | 519 | ✅ works | Both Tabby and Tamara (ADR 0019) | Checkout |
| pickup | 454 | ✅ works | Pickup point, exact place after payment | Checkout, VSettings |
| capacity | 442 | ✅ works | Weekly quantity | VProduct |
| hijri_dates | 412 | ✅ works | Seasonal dates show the Hijri date too (ADR 0020) | ProductPreorder |
| seasonal_preorder_dates | 411 | ✅ works | Dates checked against the Umm al-Qura calendar, Hijri shown | ProductPreorder |
| tiered | 397 | ✅ works | Quantity price tiers | VProduct |
| preorder | 383 | ✅ works | Pre-order window (ADR 0016) | ProductPreorder |
| store_story | 373 | ✅ works | Store profile and story | VStoreProfile |
| liquid | 203 | ✅ works | Liquids parcel type | VProduct |
| heavy | 172 | ✅ works | Shipping by size | VSettings |
| fragile | 171 | ✅ works | Fragile parcel type | VProduct |
| dispute_video | 166 | ✅ works | Photo or 30-second video | ReportProblem |
| bnpl_declined | 129 | ✅ works | Other methods offered, cart kept | IntegrationStates |
