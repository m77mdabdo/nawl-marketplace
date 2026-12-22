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

## Launch decisions (working assumptions)

| Decision | Assumption |
|---|---|
| Payment at launch | mada, Apple Pay and Visa/Mastercard through one Saudi gateway (Moyasar or Tap) |
| Shipping | Each family ships herself and sets a fee per city; a carrier integration comes later |
| Vendor review time | A decision within 48 hours, shown to the applicant |

Details, plus the buyer–vendor chat, notifications and webhooks, are in [system-design.md](system-design.md#messaging-notifications-and-webhooks).
