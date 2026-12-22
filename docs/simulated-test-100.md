# Simulated walkthrough: 100 home businesses

**What this is:** a rule-based run of the current design against 100 fictional home businesses. A script ([`scripts/sim100.py`](../scripts/sim100.py), seed 20261222) gives each business a category, a city and one to three needs, then checks every need against what the screens support today. The raw rows are in [simulated-test-100.csv](simulated-test-100.csv).

**What this is not:** a test with real people or a market study. The mix of categories, cities and needs comes from weights I chose; change them in the script and the numbers change. Use it to rank design gaps, not to predict demand.

Run after [ADR 0015](architecture/adr/0015-launch-rules-for-special-products-and-accounts.md) and the fixes from the [10-business walkthrough](simulated-test.md).

## Headline

| | Businesses |
|---|---|
| In the generated sample | 100 |
| In a launch city (Riyadh, Jeddah, Dammam and Khobar, Buraidah) | 69 |
| Outside the launch cities: waiting list | 31 |
| In a launch city but the product type is not supported (services, digital, licensed cosmetics) | 3 |
| **Can register and sell at launch** | **66** |
| ...and hit no gap at all (limits allowed) | 26 |
| ...and every need fully met | 9 |

So the core flow works for 66 of the 69 launch-city businesses. 40 of those 66 still hit at least one gap in a secondary need; the table below ranks them.

## Needs, ranked

| Need | Businesses | Result | Why | Where |
|---|---|---|---|---|
| notify_me | 11 | ❌ gap | No 'tell me when it's back' on sold-out products | Product |
| voice | 11 | ❌ gap | No voice notes in chat for owners who prefer speaking to typing | Chat, VChat |
| cod | 9 | ❌ gap | No cash on delivery; the guarantee relies on prepayment | Checkout |
| bnpl | 9 | ❌ gap | No instalments (e.g. Tabby, Tamara) | Checkout |
| subscription | 9 | ❌ gap | No repeat order (weekly bread, lunch boxes); buyer reorders by hand | Orders |
| preorder | 9 | ❌ gap | No pre-order window for seasons (Ramadan, Eid) with a ship-from date | VProduct, Product |
| tiered | 7 | ❌ gap | No quantity discount (e.g. 10+ boxes) | VProduct options |
| pickup | 6 | ❌ gap | No 'pick up from my home' delivery option | Cart, Checkout, VSettings |
| multi_city | 3 | ❌ gap | A store has one city; a family producing in two cities cannot ship from both | Register, VSettings |
| services | 2 | ❌ gap | Nawl sells products only; no bookings, visits or time slots | Whole product |
| heavy | 2 | ❌ gap | Shipping is a flat price per city; no weight or size tiers for heavy items | VSettings shipping |
| digital | 2 | ❌ gap | No digital downloads; every product is shipped | VProduct, Checkout |
| city | 31 | ⛔ blocked | City outside the launch cities: joins the waiting list | Register |
| licence | 1 | ⛔ blocked | Product needs a licence; not accepted at launch (restricted list) | Register, ATaxonomy |
| gcc_buyers | 13 | ⚠️ works with a limit | One install per country (ADR 0011); buyers abroad cannot order from the KSA store | Architecture |
| b2b_invoice | 9 | ⚠️ works with a limit | Tax invoice only if the family adds a VAT number; receipt otherwise, shown before payment | Checkout, VSettings |
| personalise | 7 | ⚠️ works with a limit | Only through a custom request in chat; no name field on the product | Product |
| english | 6 | ⚠️ works with a limit | English version is an open decision | All |
| helper | 5 | ⚠️ works with a limit | Helper accounts designed but P2 (after launch) | VSettings |
| chilled | 4 | ⚠️ works with a limit | Allowed only for buyers in the family's city (ADR 0015) | VProduct parcel type |
| gift | 20 | ✅ works | Gift card message, hide prices | Checkout |
| variants | 20 | ✅ works | Product options with own price and stock | VProduct |
| custom | 13 | ✅ works | Custom request + offer card + normal checkout | Chat, CustomRequest, VOffer |
| long_prep | 10 | ✅ works | Preparation list to 14 days (build note); longer through a custom offer | VProduct, VOffer |
| capacity | 7 | ✅ works | 'Available this week' quantity | VProduct |
| vacation | 7 | ✅ works | Vacation mode with return date | VSettings |
| reviews | 6 | ✅ works | Reviews with family reply | Product, VReviews |
| liquid | 4 | ✅ works | Parcel type 'liquids' with packing rules | VProduct |
| relative_bank | 4 | ✅ works | First-degree relative with proof and manual check | VReg3 |
| fragile | 3 | ✅ works | Parcel type 'fragile', shown to buyer | VProduct |

## What to do with the gaps

Ranked by how many businesses they touch and how cheap they are. Nothing here is built yet.

| Priority | Gap | Businesses | Suggestion |
|---|---|---|---|
| 1 | "Tell me when it's back" on sold-out products | 11 | Small: a button on the product and one notification event. Build with task 14 |
| 2 | Voice notes in chat | 11 | Medium: audio messages through the same private, re-encoded storage as images (threat H4); 60-second limit |
| 3 | Seasonal pre-orders (Ramadan, Eid) | 9 | Medium: "Taking orders until X, ships from Y" on the product; ties into capacity per week |
| 4 | Repeat orders (weekly bread, lunch boxes) | 9 | Start with "Order again every week" as a reminder, not a stored-card subscription |
| 5 | Cash on delivery / instalments | 9 + 9 | Decision, not design: COD breaks the guarantee model; instalments (Tabby, Tamara) are a gateway question |
| 6 | Quantity discount | 7 | Small: tiers inside product options (10+, 50+) |
| 7 | Pick up from the family's home | 6 | Medium: privacy risk (home address); offer a nearby meeting point or keep it off at launch |
| 8 | Heavy items, two cities, services, digital | 2–3 each | Leave for after launch |

Limits that are intentional: cities outside the launch wave (waiting list), buyers in other GCC countries (one install per country), chilled food outside the family's city, helper accounts after launch, English as an open decision.

## The 100 businesses

| # | Business | Category | City | Result | Needs checked |
|---|---|---|---|---|---|
| 1 | خيرات هند | عبايات | الرياض | ❌ gap | english: limit | notify_me: gap | custom: pass |
| 2 | دار ريم | أكل وحلويات | مكة المكرمة | ⛔ blocked | city: blocked | gift: pass | notify_me: gap | variants: pass |
| 3 | روائح ريم | تطريز | الرياض | ⚠️ works with a limit | personalise: limit |
| 4 | دار عبير | عطور وبخور | الدمام والخبر | ✅ works | liquid: pass |
| 5 | أم سعد | عطور وبخور | الرياض | ❌ gap | gcc_buyers: limit | cod: gap |
| 6 | لمسات الهنوف | عبايات | حائل | ⛔ blocked | city: blocked | gcc_buyers: limit | bnpl: gap |
| 7 | أم سلمى | أكل وحلويات | الرياض | ❌ gap | capacity: pass | tiered: gap |
| 8 | روائح وعد | خدمات منزلية (حناء، تفصيل، ضيافة) | جازان | ⛔ blocked | city: blocked | services: gap |
| 9 | خيرات فهد | أكل وحلويات | الرياض | ❌ gap | custom: pass | b2b_invoice: limit | voice: gap |
| 10 | حرفة الهنوف | أكل وحلويات | جدة | ✅ works | gift: pass |
| 11 | سفرة هند | تطريز | مكة المكرمة | ⛔ blocked | city: blocked | voice: gap | reviews: pass |
| 12 | مطبخ منيرة | أكل وحلويات | الرياض | ❌ gap | pickup: gap | subscription: gap | reviews: pass |
| 13 | حرفة وعد | ولائم مجمّدة | الرياض | ❌ gap | pickup: gap | subscription: gap |
| 14 | بيت أسماء | أكل وحلويات | تبوك | ⛔ blocked | city: blocked | cod: gap | subscription: gap | pickup: gap |
| 15 | بيت نورة | ولائم مجمّدة | الرياض | ⚠️ works with a limit | chilled: limit | capacity: pass |
| 16 | روائح الجوهرة | تمور وقهوة | الرياض | ❌ gap | preorder: gap | variants: pass |
| 17 | لمسات الجوهرة | أكل وحلويات | جدة | ❌ gap | notify_me: gap | voice: gap |
| 18 | ركن نورة | عطور وبخور | الرياض | ⚠️ works with a limit | b2b_invoice: limit | variants: pass | vacation: pass |
| 19 | مطبخ سلمى | فخار وحرف يدوية | أبها | ⛔ blocked | city: blocked | heavy: gap |
| 20 | روائح نورة | أكل وحلويات | الرياض | ❌ gap | voice: gap |
| 21 | ركن سعد | عبايات | حائل | ⛔ blocked | city: blocked | custom: pass | long_prep: pass |
| 22 | أم الهنوف | ملابس أطفال | بريدة | ❌ gap | bnpl: gap | variants: pass |
| 23 | ركن غادة | تمور وقهوة | جدة | ⚠️ works with a limit | gcc_buyers: limit | variants: pass |
| 24 | سفرة وعد | تمور وقهوة | الدمام والخبر | ❌ gap | multi_city: gap | gift: pass | preorder: gap |
| 25 | مطبخ لطيفة | أكل وحلويات | المدينة المنورة | ⛔ blocked | city: blocked | pickup: gap | cod: gap | subscription: gap |
| 26 | سفرة أسماء | تمور وقهوة | الرياض | ❌ gap | multi_city: gap | gcc_buyers: limit | variants: pass | voice: gap |
| 27 | خيرات عبير | تطريز | المدينة المنورة | ⛔ blocked | city: blocked | helper: limit | gift: pass |
| 28 | روائح عبير | عطور وبخور | الدمام والخبر | ⚠️ works with a limit | gift: pass | b2b_invoice: limit |
| 29 | أم مها | عبايات | جدة | ⚠️ works with a limit | long_prep: pass | variants: pass | english: limit |
| 30 | سفرة مها | أكل وحلويات | المدينة المنورة | ⛔ blocked | city: blocked | voice: gap |
| 31 | خيرات حصة | أكل وحلويات | جازان | ⛔ blocked | city: blocked | tiered: gap | gift: pass |
| 32 | لمسات نورة | ملابس أطفال | جدة | ❌ gap | bnpl: gap | personalise: limit |
| 33 | روائح سعد | تطريز | المدينة المنورة | ⛔ blocked | city: blocked | variants: pass | english: limit |
| 34 | ركن غادة | عبايات | الرياض | ❌ gap | notify_me: gap | gcc_buyers: limit |
| 35 | بيت غادة | عطور وبخور | الدمام والخبر | ✅ works | liquid: pass | gift: pass | reviews: pass |
| 36 | مطبخ عبير | فخار وحرف يدوية | جدة | ⚠️ works with a limit | english: limit | fragile: pass | reviews: pass |
| 37 | ركن نورة | أكل وحلويات | المدينة المنورة | ⛔ blocked | city: blocked | tiered: gap | gift: pass |
| 38 | لمسات غادة | عبايات | مكة المكرمة | ⛔ blocked | city: blocked | long_prep: pass | custom: pass | gcc_buyers: limit |
| 39 | لمسات مها | أكل وحلويات | الرياض | ❌ gap | notify_me: gap | voice: gap | b2b_invoice: limit |
| 40 | لمسات هند | صابون ومستحضرات عناية | جدة | ⛔ blocked | licence: blocked |
| 41 | حرفة منيرة | أكل وحلويات | الدمام والخبر | ❌ gap | personalise: limit | cod: gap | reviews: pass |
| 42 | حرفة عبير | أكل وحلويات | بريدة | ❌ gap | preorder: gap | notify_me: gap | capacity: pass |
| 43 | روائح غادة | ولائم مجمّدة | الدمام والخبر | ❌ gap | subscription: gap | capacity: pass |
| 44 | لمسات الجوهرة | أكل وحلويات | جدة | ❌ gap | pickup: gap | custom: pass |
| 45 | بيت حصة | ولائم مجمّدة | الدمام والخبر | ❌ gap | cod: gap | chilled: limit |
| 46 | لمسات فهد | تطريز | جدة | ⚠️ works with a limit | helper: limit | long_prep: pass |
| 47 | أم الهنوف | فخار وحرف يدوية | جدة | ✅ works | fragile: pass | long_prep: pass | custom: pass |
| 48 | ركن نورة | عبايات | المدينة المنورة | ⛔ blocked | city: blocked | bnpl: gap |
| 49 | ركن حصة | أكل وحلويات | تبوك | ⛔ blocked | city: blocked | personalise: limit | long_prep: pass |
| 50 | أم فهد | تطريز | أبها | ⛔ blocked | city: blocked | custom: pass | gift: pass | reviews: pass |
| 51 | دار أسماء | عطور وبخور | الرياض | ❌ gap | bnpl: gap | variants: pass | helper: limit |
| 52 | سفرة الجوهرة | أكل وحلويات | جدة | ❌ gap | voice: gap |
| 53 | ركن وعد | فخار وحرف يدوية | أبها | ⛔ blocked | city: blocked | custom: pass | long_prep: pass | fragile: pass | voice: gap |
| 54 | حرفة سلمى | ولائم مجمّدة | مكة المكرمة | ⛔ blocked | city: blocked | subscription: gap |
| 55 | بيت غادة | أكل وحلويات | الرياض | ✅ works | custom: pass | capacity: pass | relative_bank: pass |
| 56 | مطبخ منيرة | ولائم مجمّدة | الرياض | ⚠️ works with a limit | chilled: limit | capacity: pass |
| 57 | مطبخ فهد | ملابس أطفال | جدة | ❌ gap | variants: pass | notify_me: gap | gift: pass |
| 58 | أم فهد | خدمات منزلية (حناء، تفصيل، ضيافة) | الدمام والخبر | ❌ gap | services: gap |
| 59 | روائح ريم | عبايات | الرياض | ❌ gap | variants: pass | cod: gap |
| 60 | دار الهنوف | تمور وقهوة | جازان | ⛔ blocked | city: blocked | multi_city: gap | gcc_buyers: limit | b2b_invoice: limit |
| 61 | لمسات غادة | فخار وحرف يدوية | جدة | ❌ gap | heavy: gap | english: limit |
| 62 | خيرات وعد | أكل وحلويات | مكة المكرمة | ⛔ blocked | city: blocked | pickup: gap | preorder: gap |
| 63 | حرفة مها | أكل وحلويات | جدة | ❌ gap | tiered: gap | notify_me: gap | variants: pass | vacation: pass |
| 64 | خيرات الهنوف | تمور وقهوة | الرياض | ❌ gap | tiered: gap | gcc_buyers: limit | variants: pass |
| 65 | مطبخ لطيفة | عطور وبخور | بريدة | ❌ gap | liquid: pass | bnpl: gap |
| 66 | دار سعد | عطور وبخور | أبها | ⛔ blocked | city: blocked | bnpl: gap | gift: pass | variants: pass |
| 67 | حرفة سعد | عطور وبخور | الرياض | ⚠️ works with a limit | gcc_buyers: limit | gift: pass | vacation: pass |
| 68 | خيرات لطيفة | أكل وحلويات | الرياض | ⚠️ works with a limit | personalise: limit | custom: pass | vacation: pass |
| 69 | أم لطيفة | أكل وحلويات | بريدة | ❌ gap | preorder: gap |
| 70 | لمسات منيرة | أكل وحلويات | المدينة المنورة | ⛔ blocked | city: blocked | personalise: limit | subscription: gap |
| 71 | بيت منيرة | تطريز | جازان | ⛔ blocked | city: blocked | gift: pass | long_prep: pass | helper: limit |
| 72 | أم سلمى | عطور وبخور | مكة المكرمة | ⛔ blocked | city: blocked | b2b_invoice: limit | gift: pass |
| 73 | خيرات الجوهرة | عبايات | الدمام والخبر | ❌ gap | gcc_buyers: limit | voice: gap |
| 74 | مطبخ الهنوف | أكل وحلويات | جدة | ❌ gap | capacity: pass | voice: gap | long_prep: pass |
| 75 | لمسات سلمى | منتجات رقمية (باترونات، كتب وصفات) | تبوك | ⛔ blocked | city: blocked | digital: gap |
| 76 | أم لطيفة | أكل وحلويات | بريدة | ❌ gap | preorder: gap |
| 77 | دار الهنوف | فخار وحرف يدوية | بريدة | ❌ gap | custom: pass | cod: gap |
| 78 | خيرات سلمى | ولائم مجمّدة | الدمام والخبر | ❌ gap | subscription: gap | cod: gap |
| 79 | حرفة لطيفة | تمور وقهوة | الرياض | ❌ gap | preorder: gap | gcc_buyers: limit |
| 80 | سفرة ريم | ملابس أطفال | جدة | ❌ gap | notify_me: gap | gift: pass | vacation: pass |
| 81 | روائح وعد | أكل وحلويات | تبوك | ⛔ blocked | city: blocked | long_prep: pass |
| 82 | روائح لطيفة | تمور وقهوة | الدمام والخبر | ❌ gap | tiered: gap | preorder: gap |
| 83 | لمسات وعد | تطريز | الرياض | ⚠️ works with a limit | helper: limit | variants: pass |
| 84 | حرفة لطيفة | أكل وحلويات | جدة | ❌ gap | notify_me: gap | vacation: pass |
| 85 | مطبخ مها | تمور وقهوة | المدينة المنورة | ⛔ blocked | city: blocked | gift: pass | preorder: gap |
| 86 | لمسات هند | تطريز | الرياض | ✅ works | custom: pass |
| 87 | حرفة غادة | منتجات رقمية (باترونات، كتب وصفات) | جدة | ❌ gap | digital: gap |
| 88 | لمسات ريم | تطريز | الرياض | ⚠️ works with a limit | gift: pass | english: limit | relative_bank: pass |
| 89 | ركن سلمى | تطريز | الدمام والخبر | ✅ works | gift: pass | variants: pass |
| 90 | ركن منيرة | أكل وحلويات | مكة المكرمة | ⛔ blocked | city: blocked | b2b_invoice: limit | cod: gap |
| 91 | روائح سلمى | عبايات | المدينة المنورة | ⛔ blocked | city: blocked | bnpl: gap | notify_me: gap |
| 92 | بيت أسماء | عطور وبخور | بريدة | ⚠️ works with a limit | liquid: pass | gcc_buyers: limit | b2b_invoice: limit |
| 93 | ركن لطيفة | ملابس أطفال | جدة | ✅ works | variants: pass | gift: pass |
| 94 | ركن فهد | عبايات | الرياض | ✅ works | variants: pass |
| 95 | خيرات هند | عطور وبخور | الدمام والخبر | ⚠️ works with a limit | gift: pass | b2b_invoice: limit | relative_bank: pass |
| 96 | لمسات ريم | ولائم مجمّدة | الدمام والخبر | ⚠️ works with a limit | chilled: limit |
| 97 | لمسات سلمى | تمور وقهوة | الدمام والخبر | ⚠️ works with a limit | variants: pass | gcc_buyers: limit |
| 98 | حرفة عبير | أكل وحلويات | الأحساء | ⛔ blocked | city: blocked | custom: pass | tiered: gap | vacation: pass |
| 99 | حرفة سعد | ولائم مجمّدة | الرياض | ❌ gap | subscription: gap |
| 100 | دار لطيفة | ملابس أطفال | الدمام والخبر | ❌ gap | personalise: limit | variants: pass | bnpl: gap | relative_bank: pass |
