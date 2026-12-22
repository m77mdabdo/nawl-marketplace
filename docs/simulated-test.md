# Simulated walkthrough: 10 home businesses

**What this is:** a design walkthrough run on the clickable prototype ("Nawl screens") on 2026-12-22, playing 10 fictional home businesses, each with a different product, city and situation. Each one tried its real tasks screen by screen; click paths were checked with a script that follows the prototype's links.

**What this is not:** a test with real people. No real family or buyer took part, and no numbers here come from users. It finds gaps in the design; it does not replace the test with 3–4 real families and 3–4 real buyers (see [review.md](review.md)).

## The 10 businesses

| # | Business (fictional) | City | Product | Situation tested |
|---|---|---|---|---|
| 1 | Umm Fahd's Kitchen | Riyadh | Maamoul | Custom wedding order of 40 pieces |
| 2 | Umm Sultan | Dammam | Frozen sambosa | Food that needs cold shipping |
| 3 | Bait Al-Attar | Riyadh | Oud oil and incense | Liquids in shipping, product claims |
| 4 | Umm Noura Embroidery | Dammam | Shawls with names | Long made-to-order time |
| 5 | Lamsat Abaya | Jeddah | Abayas | Sizes and colours |
| 6 | Bait Salma Pottery | Jeddah | Incense burners | Fragile goods, category choice |
| 7 | Bait Al-Jawhara | Buraidah | Dates and coffee boxes | A company orders 200 gift boxes |
| 8 | Halawiyat Asir | Abha | Sweets | City outside the launch cities |
| 9 | Umm Saad (run by her daughter) | Riyadh | Kleija | Older owner, daughter manages the store |
| 10 | Sabun Makkah | Makkah | Handmade soap | Product that needs a licence |

## Click paths checked

| Task | Clicks | Path |
|---|---|---|
| Family: Join → application sent | 5 | Join → step 1 → step 2 → step 3 → step 4 → review status. "Finish later" on steps 2 and 3 opened the review status or skipped a step; it now saves and returns to Join |
| Family: home → add product | 2 | Home → Products → New product |
| Family: messages → send a custom offer | 2 | Messages → Chat → Custom offer |
| Family: home → cancellation requests | 2 | Home → Orders → Requests |
| Family: home → settings | **3 before, 1 after** | Settings could only be reached from the product form; now a gear icon on Home |
| Buyer: welcome → order placed | 4 | Welcome → Home → Cart → Checkout → Order placed |
| Buyer: chat offer → order placed | 2 | Chat → Checkout → Order placed |
| Buyer: tracking → dispute case | 2 | Tracking → Report a problem → Dispute case |
| Buyer: home → guarantee | 1 | Home → Nawl Guarantee |

## Results

| # | Business | Result | What happened | Change |
|---|---|---|---|---|
| 1 | Umm Fahd's Kitchen | ✅ Passed | Request, offer card, accept and pay, progress photo, receipt: all present | None |
| 2 | Umm Sultan | ⚠️ Gap | No way to mark a product as needing cold shipping; frozen food is a hidden category | Product form: "Parcel type" with "Needs cooling" shown as not available at launch. Allowing frozen food is a decision |
| 3 | Bait Al-Attar | ⚠️ Decision | Product form is fine; whether couriers accept oils and liquids and how to label them is not designed | Added to decisions |
| 4 | Umm Noura Embroidery | ✅ Passed with a note | A 10-day shawl works as a custom offer with its own delivery date. The preparation-time list on the product form must go up to at least 14 days (build note) | None in the screens |
| 5 | Lamsat Abaya | ❌ Blocked | The product form had one price and one quantity: no sizes or colours | Product form: "Product options", each with its own price and stock |
| 6 | Bait Salma Pottery | ❌ Blocked | Registration offered 4 categories; pottery and crafts were not there, though the store exists in the screens | Registration: crafts, kids' clothes and "Other"; "Fragile" parcel type with extra packing shown to the buyer |
| 7 | Bait Al-Jawhara | ⚠️ Decision | Custom offer works for 200 boxes; the company asks for a tax invoice with its VAT number, which a family on a freelance document usually cannot issue | Added to decisions |
| 8 | Halawiyat Asir | ❌ Blocked | Registration city list had launch cities only; nothing told her what happens next | Registration: "Other city" adds her to a waiting list and tells her so |
| 9 | Umm Saad | ⚠️ Gap | One login per store; the daughter would use her mother's phone and OTP | Added to decisions (helper accounts, P2) |
| 10 | Sabun Makkah | ⚠️ Gap | Nothing told her soap needs a licence until review | Registration: note on restricted categories with a link to the allowed list |

Food families (1, 2, 9) also showed that the product form had no ingredients, allergens or shelf life. Added a required "Food information" section (ingredients, allergens, shelf life, storage) shown to the buyer.

## Decisions this adds

All five were decided on 2026-12-22 in [ADR 0015](architecture/adr/0015-launch-rules-for-special-products-and-accounts.md) and drawn in the screens.


1. Frozen and chilled food at launch: allow, or keep hidden until a cold-shipping partner exists.
2. Oils, perfumes and other liquids: which couriers accept them and what labelling is required.
3. Company buyers who need a tax invoice: Nawl issues it, the family issues it, or company orders are not supported at launch.
4. Helper accounts so a relative can run the store under the owner's account (P2).
5. Bank account in a relative's name (common for families): currently refused; the name must match the ID.

## Screens changed

- Registration steps 2 and 3: "Finish later" no longer jumps to review status or skips a step.

- Family Home: settings icon.
- Registration step 2: more categories, waiting list for other cities, restricted-category note, food document note.
- New product: product options, food information, parcel type, "accept custom orders" switch.
