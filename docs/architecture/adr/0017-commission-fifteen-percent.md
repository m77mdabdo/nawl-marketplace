# ADR 0017: Commission is 15% of the product price

- **Status:** Accepted
- **Date:** 2026-12-22

## Decision

- Nawl's commission is **15%** of the price of the products in a child order. Shipping is not commissioned.
- VAT on the commission (15% in Saudi Arabia, from the `Country` configuration) is added on top and deducted with it, so a family keeps **82.75%** of the product price plus all of its shipping fee.
- VAT on the commission applies only while Nawl is VAT-registered: `vat.platform_registered` in the country configuration, switched in admin (Commission and VAT). Switched off, the family keeps **85%** of the product price and no tax invoice is issued for the commission. Both cases are covered by `scripts/check_commission.py`.
- Family discount codes reduce the product price first; commission is charged on the price after the discount. Nawl-wide campaigns are paid by Nawl and do not reduce the family's share.
- Custom offers use the same rule on the offer price.
- Rounding: each amount is rounded to the halala, half up, in integer minor units (ADR 0003).
- The rate can be changed per family in the admin; every change is logged and applies to new orders only. Payout hold after receipt: 2 days (the 48-hour report window).

## Worked examples (shown in the screens)

| Case | Products | Shipping | Commission 15% | VAT on commission | Family receives |
|---|---|---|---|---|---|
| Earnings calculator (Join) | 3,000.00 | — | 450.00 | 67.50 | 2,482.50 |
| Order #10248 (family order screen) | 190.00 | 20.00 | 28.50 | 4.28 | 177.22 |
| Custom offer | 220.00 | — | 33.00 | 4.95 | 182.05 |
| Monthly report | 3,420.00 | — | 513.00 | 76.95 | 2,830.05 |

These numbers are checked by `scripts/check_commission.py`.
