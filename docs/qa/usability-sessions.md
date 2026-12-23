# Usability sessions: plan

Moderated sessions with 5 buyers and 5 home businesses in Riyadh, on the clickable prototype, before any code. The automated QA round proved the screens work; these sessions test whether people understand them and trust them. The full facilitator script, in Arabic, is kept with the project documents.

## Questions to answer

1. Can a buyer order a gift for their city without help, and do they understand that a multi-family order arrives as separate parcels?
2. Do buyers understand the Nawl Guarantee (money held until they receive the order) well enough to pay in advance?
3. Do buyers find instalments (Tabby, Tamara) and understand they finish on the provider's page?
4. Do families understand what they keep after the 15% commission and its VAT before they register?
5. Are registration and the food documents clear, or do families stop there?
6. Can a family prepare an order and send a custom offer from a phone?

## Participants

| # | Buyers | # | Families |
|---|---|---|---|
| B1 | Woman who buys home-made food for occasions on Instagram or WhatsApp | F1 | Sells food, holds a health certificate |
| B2 | Man who buys gifts (incense, perfume) for family | F2 | Sells food, no licence yet |
| B3 | Paid with Tabby or Tamara in the last 6 months | F3 | Embroidery or abayas |
| B4 | Over 45, buys online rarely | F4 | Incense or perfume |
| B5 | Buys mostly on a computer | F5 | Sells on WhatsApp only, no store |

Excluded: people working in design, software or digital marketing; friends and relatives of the team. Same incentive for everyone, set by the owner before recruiting.

## Tasks and success

| Task | Starts at | Success |
|---|---|---|
| B-1 Buy a gift | Home | Reaches "Order placed" in under 4 minutes and explains what happens to the money if nothing arrives |
| B-2 Instalments | Checkout | Picks Tabby or Tamara and reaches "Payment pending" |
| B-3 Ask before buying | Product | Opens the chat with the family or finds the ingredients |
| B-4 Custom request | Product | Sends the request and returns to the chat |
| B-5 Problem with an order | Tracking | Sends the report and reaches the case page |
| B-6 Search | Home | Reaches search results |
| F-1 Earnings | Join | Says 82.75 SAR from a 100 SAR sale (15 commission, 2.25 VAT), shipping kept in full |
| F-2 Register | Registration step 1 | Reaches review status; names the documents and the 48-hour reply |
| F-3 New product | Family home | Finds price, preparation time and shipping per city |
| F-4 New order | Family home | Reaches the print screen |
| F-5 Custom offer | Order detail | Sends an offer and reads the net shown |
| F-6 Documents | Family home | Reaches documents; knows food products stop on the expiry day |
| F-7 Payout timing | Wallet | Says 2 days after the buyer confirms receipt (or 5 days after shipping if they don't) |

Target: each main task (B-1, B-5, F-1, F-2, F-4) completed without help by at least 4 of 5, average ease 5 of 7 or higher.

## Privacy

Spoken consent before recording; screen and voice only, no faces; notes by participant number; contact details deleted once the incentive is paid; no real card, ID, IBAN or document entered in the prototype.

## After the sessions

Issues seen with 3 or more of 5 are fixed before code; 2 of 5 if serious; 1 of 5 is logged and watched. Each fix gets a defect number in [test-report.md](test-report.md), then the automated suite runs again. The journey assumptions in [user-journeys.md](../user-journeys.md) are marked confirmed, changed or not seen.
