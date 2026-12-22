# ADR 0015: Launch rules for special products, invoices and accounts

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

The walkthrough with 10 fictional home businesses ([simulated-test.md](../../simulated-test.md)) left five open questions: chilled food, liquids, company invoices, helpers who run the store, and bank accounts in a relative's name. Each one either blocks a common kind of family or opens a fraud or compliance risk.

## Decision

1. **Chilled and frozen food:** allowed at launch, **inside the family's own city only**, delivered by the family on the day it is shipped. The product's parcel type is `chilled`; such products are shown only to buyers in the same city. National cold shipping waits for a courier partner.
2. **Liquids, oils and perfumes:** allowed. Parcel type `liquid` requires a sealed container, a leak-proof bag and a "liquids" label on the box; the family confirms this when marking the order shipped. Which couriers accept liquids is checked during onboarding and kept in the shipping settings.
3. **Company invoices:** the buyer can ask for an invoice for a company (name and VAT number). A family that has added its VAT registration number issues a tax invoice for its child order; any other family issues a receipt without VAT, and the checkout says so per family **before** payment. Nawl issues its own tax invoice to the family for commission. To be confirmed with an accountant before launch.
4. **Helpers:** the owner can invite helpers by phone (OTP sign-in of their own). Helpers can handle orders, messages and products; they cannot see the wallet, request payouts or change the bank account. Every action is logged with the helper's name. Backlog task 36 (P2).
5. **Bank account in a relative's name:** allowed only for a first-degree relative (husband, father, son, brother), with proof of the relationship (family record) and a manual check before the first payout. Changing it later follows the same rule plus the 72-hour hold.

## Consequences

- New product field `parcel_type` (`standard`, `fragile`, `liquid`, `chilled`) and a same-city filter for `chilled` in catalogue queries.
- New vendor fields `vat_number` (optional) and `payout_account_holder_relation` with a document id; new table for helpers (`{prefix}nawl_vendor_members`: vendor_id, user_id, role, invited_at, revoked_at).
- Threat model rows V6 and V7.
- Copy in registration, product form, settings and checkout (see ui-screens.md).

## Alternatives considered

- Hide chilled food until a cold courier exists: safer, but it removes one of the most common home businesses.
- Refuse company invoices: simpler, but companies are the largest orders for gift boxes.
- Share the owner's login with relatives: what happens today on other platforms; no audit trail and OTPs go to one phone.
