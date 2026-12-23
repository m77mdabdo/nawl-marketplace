# Nawl user journeys

Phase 3. A full journey map for the buyer and for the vendor family: at each stage, what they do, where it happens, what they think, the pain point, what we will build to solve it, how we measure success, and how they feel. Followed by the Nawl team's workflow.

Interactive board: [Nawl user journeys](https://claude.ai/artifact/BXFEhCbdYEbQSAWg5swmdE)

**Top 3 risks:** buyer trust in home-made food, surprise shipping costs when buying from several families, and a hard vendor sign-up (documents and waiting).

> Thoughts and emotions are assumptions based on the personas in the [brand strategy](brand-strategy.md). Validate them by interviewing 5 real buyers and 5 real families before the final design.

## 1. Buyer journey

**Persona: Reem, 34, Jeddah.** Working mother who buys gifts and food for occasions. **Wants:** something special and authentic, delivered on time. **Worried about:** unreliable quality, and photos that don't look like the real thing.

| Stage | Doing | Where | Thinking | Pain point | What we build | Success metric | Feeling |
|---|---|---|---|---|---|---|---|
| 1. Discover | Sees an ad or post, or searches "home-made ma'amoul Jeddah" | Instagram, TikTok, Google → Home | "Is this really home-made, or a shop?" | Hard to tell a real family from a shop | Home page showing the families' faces and stories | Visits per channel | Curious |
| 2. Browse | Filters by city, occasion and price | Category, search, filters | "I need it before Thursday" | Doesn't know who delivers to her city, or when | "Delivers to your city" filter and preparation time on each card | Product open rate | Excited |
| 3. Decide | Reads the description, checks the family and reviews | Product page, store page, chat | "Are these photos real? Is it clean?" | Trust in the hygiene and quality of home food | Verified-family badge, real photos, and chat with the family before buying | Add-to-cart rate | Doubtful |
| 4. Purchase | Adds items from several families and pays | Cart, checkout | "Why is shipping charged twice?" | Per-family shipping surprises her at the end | Per-family shipping shown on the product page; mada and Apple Pay | Checkout completion rate | Anxious about shipping |
| 5. Wait | Waits and tracks the order | My orders, WhatsApp and email notifications | "Why did one part arrive and not the other?" | One order arrives in several parts | A status per family, with in-app and WhatsApp notifications at every step | On-time delivery rate | Waiting |
| 6. Receive and review | Receives, tries, reviews | My orders → review | "It tastes like my mother's" | If something is wrong, she doesn't know who to contact | A "Report a problem" button and a chat on the order itself | Review rate and average rating | Happy |
| 7. Return | Orders again or sends a gift | Favourites, reorder | "I'll order for next Friday's gathering" | Forgets the family's name | Follow a family, one-tap reorder | Repeat purchase within 60 days | Coming back |

## 2. Vendor family journey

**Persona: Umm Fahd, 45, Riyadh.** Has made ma'amoul and kleija for 20 years, sells on WhatsApp and through people she knows. **Wants:** steady orders, guaranteed payment, and not wasting her time on replies. **Worried about:** complicated technology and late money.

| Stage | Doing | Where | Thinking | Pain point | What we build | Success metric | Feeling |
|---|---|---|---|---|---|---|---|
| 1. Hear about Nawl | Hears about Nawl from a group, an association or an ad | WhatsApp, associations, Instagram → "Join Nawl" page | "How much will they take from me?" | Commission and earnings aren't clear | A simple earnings calculator and a clear commission | Sign-up requests per channel | Curious |
| 2. Sign up | Fills in store details, uploads ID and freelance permit | Sign-up steps | "What is a freelance permit?" | Too many documents, too much jargon | Short steps, an explanation for each document, save and finish later | Sign-up completion rate | Confused |
| 3. Review | Waits for approval | Application status, notification | "Was I accepted or not?" | Doesn't know where her application stands | A decision within 48 hours, a clear status and a notification with the result | Review time | Anxious |
| 4. Set up the store | Uploads products with photos, prices and cities | My products (on mobile) | "The photo doesn't look as good as the real thing" | Photography and writing are hard for her | Mobile upload, a photo guide, description templates | First product published within a week | Learning |
| 5. First order | Gets an order, prepares and ships it | My orders, chat, WhatsApp notification | "I must deliver on time" | Misses the notification or gets confused by shipping | Instant notification, chat with the buyer, and a single "Shipped" button | Orders shipped on time | Thrilled by the first order |
| 6. Get paid | Checks her balance and requests a payout | My wallet | "Where is my money?" | Doesn't understand the holding period | Available and held balance, with the release date of each amount | Time to payout | Waiting for her money |
| 7. Grow | Follows reviews and adds products | Family dashboard, reports | "What sells best?" | Doesn't know how to improve | Best-selling product, reviews and tips | Monthly active families | Confident and growing |

## 3. Nawl team

| # | Step | Details | Screen | Risk and fix |
|---|------|---------|--------|--------------|
| 1 | Review family applications | Approve or reject with a reason | Families | Forged documents → manual check and private file storage |
| 2 | Review products | Publish or return with a note | Products | |
| 3 | Monitor orders | All child orders | Orders | |
| 4 | Resolve an issue or refund | Refund and reverse the commission | Issues | |
| 5 | Approve payouts | Transfer and record the reference | Payouts | The same money withdrawn twice → ledger entry the moment it is requested |
| 6 | Review the numbers | Sales, commission, tax | Reports | |

## Returns and disputes journey

When an order arrives with a problem. Food cannot be sent back, so food refunds are decided from photos. Handmade items go back to the family, and the side at fault pays the return shipping. The money for that order stays held until the case is closed.

| | 1. Report | 2. Family reply | 3. Nawl steps in | 4. Decision | 5. Money back | 6. Close |
|---|---|---|---|---|---|---|
| Buyer | Taps "Report a problem" on the order, picks a reason, adds a photo | Sees the family's reply in chat, accepts or declines | Asks Nawl to step in if there is no agreement | Gets the decision and the reason | Refund goes to the original payment method | Rates how the problem was handled |
| Family | Gets an instant notification with the report and photo | Chooses full refund, partial refund, replacement, or decline with a reason | Uploads evidence (preparation photos, tracking number) | Gets the decision and the reason | Amount is deducted from her held balance | Can reply to the review |
| Nawl team | Report is attached to the child order | Watches the timer | A moderator reviews photos and opens the chat (every access is logged) | Written decision to both sides | Refunds through the gateway, reversing entry in the ledger | Repeated reports on a family open a review of that family |
| Money | The family's balance for this order is frozen | Still frozen | Still frozen | Amount decided | Commission is refunded in proportion | The rest is released to the family |
| Time limit | Within 48 hours of delivery | 48 hours to reply | Decision within 3 working days | Immediate after the decision | Depends on the bank; the buyer is told so | Immediate |
| Pain point | "I don't know who to talk to" | The family fears losing money | Each side thinks it is right | A decision without a reason upsets people | "Where is my money?" | The buyer may not come back |
| What we build | Button on tracking and a form with a photo | Three clear options and a suggested amount | A dispute screen for the moderator with the evidence | Ready-made reasons and clear copy | "Refund on its way" status with an expected date | A rating question after closing |

Built in task 32 (Returns and disputes flow), on top of task 12 (Refunds and cancellations) and task 21 (chat).

## Custom order journey

The most common real request from buyers of home-made goods is "can you make it for my occasion?". This journey keeps that conversation, the price and the payment inside Nawl (ADR 0014).

| | 1. Ask | 2. Offer | 3. Accept and pay | 4. Making | 5. Delivery | 6. After |
|---|---|---|---|---|---|---|
| Buyer | Taps "Order it custom" on a product, in the chat "+" menu, or on a search with no results; picks the occasion and writes the idea | Sees an offer card: what, price, delivery date, time left | Taps "Accept and pay"; lands on the one-page checkout with the item in the cart | Gets a photo of the work before shipping | Taps "I received it" | Rates the family; can reorder |
| Family | Gets the request as a chat message with photos | Sends an offer from the "Custom offer" button; sees the net after commission | Gets "Paid" and the child order | Sends a progress photo | Marks shipped | Money becomes available 48 hours after receipt |
| Nawl | Masks numbers and links in messages | Stores the offer, locks the price | Creates a private one-off product at the stored price | Nothing to do | Auto-completes 5 days after shipping if the buyer does nothing | Normal ledger and dispute rules |
| Pain point | "I don't know if they do custom work" | "Is this price fair? Will it arrive on time?" | "Is it safe to pay?" | "Will it look like what I asked for?" | "Did it really arrive?" | "Can I order the same again?" |
| What we build | Entry points in three places, a short form | Offer card with expiry, budget band in the request | Guarantee line on the card and at checkout | Photo messages with captions | Receipt button and auto rule | Reorder from Orders |

Built in task 35, on top of task 9 (order split), task 15 (gateway) and task 21 (chat). Screens: buyer Chat, Custom request, vendor Chat and Send offer.

## Food documents journey (family)

A family that sells food must keep its documents valid, or its food products stop selling. This journey keeps that from surprising anyone (ADR 0018, [food-safety-by-country.md](compliance/food-safety-by-country.md)).

| | 1. Learn | 2. Upload | 3. Review | 4. Sell | 5. Before expiry | 6. Expired or renewed |
|---|---|---|---|---|---|---|
| Family | Sees on the Join page which documents its country needs | In registration step 2: family or freelance registration with a food activity, a health certificate for each person who cooks, number and expiry date | Waits; sees "decision within 48 hours" | Adds food products with the label: ingredients, allergens, best-before, licence number | Gets a reminder 30 days before, in the app and on WhatsApp | Uploads the new document; food products come back after review |
| Nawl team | Keeps the list per country in the configuration | Stores files privately; the number is hashed | Checks number, name and expiry against the issuing portal (Balady in Saudi Arabia); every decision logged | Product review checks the label fields | Watches the expiry list in the applications screen | Daily job hides food products on the expiry day; non-food products keep selling |
| Buyer | | | | Sees the label and the licence number on the product and the printed label | | Never buys from a family whose food documents have expired |
| Pain point | "What paper do I need?" | "Where do I get a health certificate?" | "Why is it taking long?" | "Do I write all the ingredients?" | Forgetting the date | Losing sales overnight |
| What we build | Country list on the Join page with links to the authority | "What is this?" next to each document | Review queue with a 48-hour timer | Label fields required for food | Reminder job | Expiry job, "Renew" button on the documents page |

Built in task 42, on top of task 7 (vendor onboarding). Screens: Join, Registration, Add product, Print order, Invoices and documents, admin Family applications.

## Paying in instalments (Tabby or Tamara)

A buyer pays for a large order or a custom offer in instalments. The family is paid exactly as for any other order (ADR 0019).

| | 1. See it | 2. Choose | 3. Provider decides | 4. Paid | 5. Delivery | 6. Refund if needed |
|---|---|---|---|---|---|---|
| Buyer | Sees both providers' messages under the price on the product page and in the cart | Picks Tabby or Tamara at checkout | Completes the provider's steps; if declined, comes back to checkout with the cart kept and the other methods offered | Sees "Order placed" only after the payment is confirmed | Confirms receipt as usual | Gets the refund through the same provider, on the provider's timing |
| Family | Nothing changes | Nothing changes | Nothing changes | Gets the child order | Ships | Share and commission are adjusted the same way as a card refund |
| Nawl | Shows the messages only when the price is inside the provider's limits | Creates the provider session from the server | Waits for the server check or verified notification; the redirect proves nothing | Marks paid, sends `purchase` to ad platforms from the server | Holds the family's money until receipt | Refunds through the provider with an idempotency key; reconciles in Finance |
| Pain point | "Can I split this?" | "Which one should I pick?" | "Was I charged twice?" | "Did it go through?" | | "When does my money come back?" |
| What we build | Both widgets, space reserved so nothing shifts | Two clear options with logos | Payment pending screen | Server confirmation | Same guarantee | Refund status in the dispute case |

Built in task 37. Screens: Product, Pre-order, Checkout, Payment pending, Payment failed, admin Payment gateway and Finance.

## Seasonal pre-order (Ramadan and Eid)

Families take orders weeks before Eid and cook close to the date. Dates are shown in Hijri and Gregorian, computed, never typed (ADR 0020).

| | 1. Plan | 2. Publish | 3. Order | 4. Close | 5. Cook and ship | 6. Late |
|---|---|---|---|---|---|---|
| Family | Sets the order-by date, the ship-from date and the total quantity | Product shows "Pre-order" with both dates and price tiers | Sees orders and how many are left | Orders stop at the order-by date or when the quantity runs out | Ships from the ship-from date, before Eid | |
| Buyer | | Sees the dates in Hijri and Gregorian, remaining quantity, tiers and instalments | Pays in full now (no deposits) | | Gets it before Eid | Gets a full refund if the family ships after the promised date |
| Nawl | Date helper with the Umm al-Qura calendar | Checks the ship-from date is before the occasion | Holds the money as usual | | Reminds the family the day before | Refunds automatically and tells the family |
| Pain point | "Will I have enough time?" | "Will people trust a pre-order?" | "Will it arrive before Eid?" | Overselling | Rush before Eid | Disappointment on the day |
| What we build | Pre-order fields | Pre-order card with both calendars | Quantity counter | Automatic close | Reminder | Late-shipping refund rule |

Built in tasks 40 and 46. Screen: Pre-order. Example in the design: Eid al-Fitr 1448 on 9 March 2027; order by 28 February (21 Ramadan), ships from 4 March (25 Ramadan).

## Design principles for the buyer journey

1. **Easy.** One path a first-time buyer can finish without help: Welcome (pick city) → Home → Product → Cart → one-page Checkout → Order placed → Orders → Tracking. Apple Pay is pre-selected; address and delivery dates show on the same page; nothing asks to sign in before checkout needs it.
2. **Creative.** The family is the product: real faces and hands, the family's story, progress photos in chat, a hand-written gift card option, custom offers, a small celebration when the order is placed.
3. **Safe.** "Nawl Guarantee" is one page and one line, repeated where people hesitate (product, checkout, order placed, chat): the money is held until receipt plus 48 hours, families are verified, numbers and links are masked in chat, offers are paid only from the offer card.

## Launch decisions (working assumptions)

Decided on 2026-12-22 (ADR 0015): chilled food inside the family's city only; liquids allowed with sealed packing; company invoices from VAT-registered families, receipts from the rest, shown before payment; helper accounts without wallet access (P2); payout account in a first-degree relative's name with proof and a manual check.

| Decision | Assumption |
|---|---|
| Payment at launch | mada, Apple Pay and Visa/Mastercard through one Saudi gateway (Moyasar or Tap) |
| Shipping | Each family ships herself and sets a fee per city; a carrier integration comes later |
| Vendor review time | A decision within 48 hours, shown to the applicant |

Details, plus the buyer–vendor chat, notifications and webhooks, are in [system-design.md](system-design.md#messaging-notifications-and-webhooks).
