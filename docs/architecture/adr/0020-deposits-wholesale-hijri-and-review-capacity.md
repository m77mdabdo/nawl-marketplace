# ADR 0020: Deposits, wholesale, Hijri dates and review capacity

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

The 10,000-business walkthrough ([simulated-test-10000.md](../../simulated-test-10000.md)) found four gaps (deposits for large custom orders, shops buying wholesale on credit, Gregorian-only dates, and a seasonal example whose dates fell after Eid) and raised a capacity question: can a small team review families and products at that scale within the promised times?

## Decision

1. **Deposits:** not offered. A partial payment would leave money owed outside the guarantee. Large custom orders are paid in full through the offer card, or in instalments with Tabby or Tamara.
2. **Wholesale on credit:** out of scope at launch. Bulk buyers use quantity price tiers and custom offers; invoices for companies follow ADR 0015.
3. **Hijri dates:** every seasonal date (pre-orders, campaigns, banners) shows the Hijri date beside the Gregorian one, computed with the Umm al-Qura calendar, never typed by hand. A design check (`scripts/check_design.py`) verifies the pairs in the screens.
4. **Review capacity:** a family's first 3 products are reviewed by a person; after that, products in low-risk categories (not food, not perfume claims) publish immediately and are sampled (1 in 10) for review. Food products and any product edited after a report are always reviewed. Family applications stay manual with the 48-hour target.

## Capacity estimate (assumptions, not data)

| Item | Assumption | Load | Staff |
|---|---|---|---|
| Family applications | 10,000 families over 6 months | about 55 a day × 8 minutes = 7.3 hours a day | 1 reviewer |
| Products, all manual | 10 products a family | about 550 a day × 2 minutes = 18 hours a day | 2–3 reviewers |
| Products, with rule 4 | 3 manual per family + food + 10% sample of the rest | about 260 a day = 9 hours a day | 1–2 reviewers |
| Support tickets | 1 ticket per 20 orders | depends on order volume | measure from the first month |

## Consequences

- Product status gets a `published_by_trust` flag and a sampling queue in the admin product review screen.
- A shared date helper formats Gregorian with Hijri for SA.
