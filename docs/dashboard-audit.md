# Dashboard audit

A task-based check of the family dashboard and the admin dashboard, run with [`scripts/audit_dashboards.py`](../scripts/audit_dashboards.py) on the design canvas. Each task names the screen that must exist, words it must show, and the screen must be reachable from the dashboard home in 3 clicks or fewer (following the prototype's links).

## Round 1 (before)

12 tasks failed:

| Dashboard | Task | Problem | Fix |
|---|---|---|---|
| Family | Print packing slip and food label | No screen | **VPrint**: packing slip, food label with ingredients, allergens, dates and licence number, gift card; PDF or print |
| Family | Commission tax invoices and statement | No screen | **VInvoices**: monthly tax invoices from Nawl, statement as PDF or Excel |
| Family | Edit store profile and story | Settings row linked to itself | **VStoreProfile**: cover, photo, name, tagline, story, city, kitchen photos; changes reviewed |
| Family | Track document expiry | No place | Documents list in **VInvoices** + alert on Home 30 days before expiry |
| Admin | Finance and reconciliation | No screen | **AFinance**: gateway, Tabby, Tamara, refunds and payouts matched; VAT on commission; export for the accountant |
| Admin | Buyers and data requests | No screen | **ABuyers**: buyer list, block, PDPL access and deletion requests with deadlines; full phone number only with a logged reason |
| Admin | Nawl campaigns | No screen | **ACampaigns**: Nawl-paid codes and campaigns, limits, cost |
| Admin | Support inbox | Help screen had nowhere to land | **ASupport**: tickets, saved replies, link to the order, hand-off to finance |
| Admin | Waiting list per city | Missing | Waiting-list column in **ATaxonomy** |
| Admin | Document expiry across families | Missing | "Certificates expiring in 30 days" filter in **AFamilies** |
| Admin | SEO settings | No screen | Task T5 |
| Admin | Ads and tracking settings | No screen | Task T6 |

Also fixed: sample numbers disagreed between screens (31 active families on the families screen against 138 on the dashboard; city counts). They now match.

## Round 2 (after)

```
## Family dashboard
PASS  See today's orders (VHome, 0 clicks) 
PASS  Prepare and ship an order (VOrder, 1 clicks) 
PASS  Print packing slip and food label (VPrint, 2 clicks) 
PASS  Add or edit a product (VProduct, 2 clicks) 
PASS  Add many products (VBulk, 2 clicks) 
PASS  Answer a custom request (VOffer, 3 clicks) 
PASS  Reply to messages (VMessages, 1 clicks) 
PASS  Reply to reviews (VReviews, 1 clicks) 
PASS  Handle cancellations (VCancels, 2 clicks) 
PASS  Answer a dispute (VDispute, 2 clicks) 
PASS  See balance and request payout (Wallet, 1 clicks) 
PASS  Download commission tax invoices and statement (VInvoices, 1 clicks) 
PASS  See sales reports (VReports, 1 clicks) 
PASS  Edit store profile and story (VStoreProfile, 2 clicks) 
PASS  Track document expiry (VInvoices, 1 clicks) 
PASS  Create discount codes (VCoupons, 2 clicks) 
PASS  Vacation mode (VSettings, 1 clicks) 
PASS  Change bank account (VBank, 2 clicks) 
## Admin dashboard
PASS  KPIs and what needs attention (ADashboard, 0 clicks) 
PASS  Approve families (AApplications, 1 clicks) 
PASS  Manage families and suspend (AFamilies, 1 clicks) 
PASS  Review products (AProducts, 1 clicks) 
PASS  Orders and refunds (AOrders, 1 clicks) 
PASS  Disputes (ADisputes, 1 clicks) 
PASS  Chat reports (AChatReports, 1 clicks) 
PASS  Payouts (APayouts, 1 clicks) 
PASS  Finance: reconciliation with gateway, Tabby, Tamara and VAT export (AFinance, 1 clicks) 
PASS  Buyers and data requests (PDPL) (ABuyers, 1 clicks) 
PASS  Nawl campaigns and coupons (ACampaigns, 1 clicks) 
PASS  Support inbox (ASupport, 1 clicks) 
PASS  Categories, cities and waiting list (ATaxonomy, 1 clicks) 
PASS  Banners (ABanners, 1 clicks) 
PASS  Payment gateway and BNPL (APayments, 1 clicks) 
PASS  Webhook log (AWebhooks, 1 clicks) 
PASS  Notification templates (ATemplates, 1 clicks) 
PASS  Users and roles (ARoles, 1 clicks) 
PASS  Audit log (AAudit, 1 clicks) 
PASS  Document expiry across families (AFamilies, 1 clicks) 
FAIL  SEO settings (ASeo) no screen
FAIL  Ads and tracking settings (AMarketing) no screen

2 failing
```
