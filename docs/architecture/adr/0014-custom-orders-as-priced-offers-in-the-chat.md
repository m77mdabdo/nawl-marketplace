# ADR 0014: Custom orders as priced offers in the chat

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Home-made goods are often made to order: 40 pieces for an engagement, a name on a card, a size for a child. Buyers already ask these questions in the chat. Without a priced path inside Nawl, the family and the buyer agree on a price in messages and are tempted to settle by bank transfer, which removes the buyer's protection, the family's ledger record and Nawl's commission (threat H2).

## Decision

Add one structured path for custom orders, inside the existing conversation:

1. The buyer sends a **custom request** (occasion, description, quantity, needed-by date, budget band, up to 3 photos). It is a chat message of kind `custom_request`; it creates no money object.
2. The family sends an **offer** (title, details, price in minor units, delivery date, valid 24 or 48 hours), stored in `{prefix}nawl_offers` and shown as a message of kind `offer`.
3. When the buyer accepts, the server re-reads the offer, checks the buyer, status and expiry under a row lock, creates a **private one-off WooCommerce product** (hidden from catalogue and search, stock 1, purchasable only by that buyer) at the stored price, and adds it to the cart. The accept endpoint takes an idempotency key.
4. From there the order is an ordinary order: parent and child orders (ADR 0002), commission and ledger, the 48-hour report window and disputes.

## Consequences

- No second checkout or money path to secure; the offer only creates a product.
- Families get one place to price special work, which makes "pay me outside" requests easier to spot and report.
- Expired or withdrawn offers are closed by an Action Scheduler job; their private products are trashed after 30 days.
- Private products must be excluded from catalogue queries, sitemaps, feeds and JSON-LD.
- Backlog task 35, API paths under the "Custom orders" tag in `docs/api/openapi.yaml`.

## Alternatives considered

- A separate "custom order" checkout with free-form amounts: a second money path, more to test and secure.
- Letting the family edit a product's price for one buyer: changes the price for everyone and breaks reviews and analytics.
- No custom orders at launch: the most common real request goes off-platform.
