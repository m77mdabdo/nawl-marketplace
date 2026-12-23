# UI screens

Phase 4, steps 2 to 4: wireframes, final screens and components. 110 screens: 6 wireframes, 46 buyer mobile, 7 buyer desktop, 26 family dashboard, 22 admin, and 3 component and state boards. Arabic first, RTL, mobile first (390 × 844). Built on the Nawl design system ([brand/tokens.json](../brand/tokens.json)): wool ground, one accent (fuwwa `#9E4F36`), IBM Plex Sans Arabic for the interface and Reem Kufi for display headings.

Interactive canvas: https://claude.ai/artifact/DudLUHcaPfdPPBUBTAGFxw · Sitemap: [sitemap.md](sitemap.md)

Screens use real photography from Unsplash (free licence), colour-graded to the brand palette; see [design/photo-credits.md](../design/photo-credits.md). They are samples: at launch, product and store photos come from the families.

## Wireframes

| # | Screen | Image |
|---|---|---|
| 1 | Home | [wireframe-01-home](../design/screens/wireframe-01-home.jpg) |
| 2 | Product | [wireframe-02-product](../design/screens/wireframe-02-product.jpg) |
| 3 | Cart | [wireframe-03-cart](../design/screens/wireframe-03-cart.jpg) |
| 4 | Checkout | [wireframe-04-checkout](../design/screens/wireframe-04-checkout.jpg) |
| 5 | Chat | [wireframe-05-chat](../design/screens/wireframe-05-chat.jpg) |
| 6 | Vendor registration | [wireframe-06-vendor-registration](../design/screens/wireframe-06-vendor-registration.jpg) |

## Buyer

| # | Screen | What it solves | Image |
|---|---|---|---|
| 1 | Home | City-aware discovery: "Delivers to: Riyadh", categories, products that reach the buyer this week, new families | [buyer-01-home](../design/screens/buyer-01-home.jpg) |
| 2 | Category | "Delivers to your city" filter on by default; preparation time on each card | [buyer-02-category](../design/screens/buyer-02-category.jpg) |
| 3 | Product | Verified-family badge, delivery estimate and this family's shipping fee, "Ask the family before buying" | [buyer-03-product](../design/screens/buyer-03-product.jpg) |
| 4 | Cart | Items grouped by family, shipping per family, note that orders arrive as separate shipments | [buyer-04-cart](../design/screens/buyer-04-cart.jpg) |
| 5 | Checkout | One page: delivery or pickup point, delivery date per family, gift card message and "hide prices", Apple Pay pre-selected, Nawl Guarantee line, one black Apple Pay button; "Invoice for a company" with per-family tax invoice or receipt (ADR 0015) | [buyer-05-checkout](../design/screens/buyer-05-checkout.jpg) |
| 6 | Payment failed | Says nothing was charged and the cart is kept | [buyer-06-payment-failed](../design/screens/buyer-06-payment-failed.jpg) |
| 7 | Order tracking | Per-family timeline; "I received it" (auto after 5 days from shipping), "Report a problem", cancel before shipping | [buyer-07-order-tracking](../design/screens/buyer-07-order-tracking.jpg) |
| 8 | Messages | Conversations with families, unread counts, reminder to keep payment in Nawl | [buyer-08-messages](../design/screens/buyer-08-messages.jpg) |
| 9 | Chat | Family header with verified badge and reply time; product context; progress photo; custom offer card with expiry and "Accept and pay"; masked-number notice; read receipts; typing indicator; quick replies; "+" opens a custom request | [buyer-09-chat](../design/screens/buyer-09-chat.jpg) |
| 10 | Notifications | New and earlier, mark all as read | [buyer-10-notifications](../design/screens/buyer-10-notifications.jpg) |
| 11 | Notification settings | Per event: in-app, WhatsApp, email; browser push later; security messages always on | [buyer-11-notification-settings](../design/screens/buyer-11-notification-settings.jpg) |
| 12 | Login with OTP | 6-digit code (one-time-code autofill), resend timer, change number, email fallback | [buyer-12-login-otp](../design/screens/buyer-12-login-otp.jpg) |
| 13 | Account | Every row opens its screen: orders, favourites, addresses, notifications, guarantee, help, privacy; sign out; delete account | [buyer-13-account](../design/screens/buyer-13-account.jpg) |
| 14 | Empty cart | Points to families that ship to the buyer's city | [buyer-14-empty-cart](../design/screens/buyer-14-empty-cart.jpg) |
| 15 | 404 | Same layout for server error and maintenance | [buyer-15-not-found](../design/screens/buyer-15-not-found.jpg) |
| 16 | Family store | Cover, verified badge, story, follow and message, products by category | [buyer-16-family-store](../design/screens/buyer-16-family-store.jpg) |
| 17 | Search results | Matching family first, then products, "delivers to Riyadh" on by default | [buyer-17-search-results](../design/screens/buyer-17-search-results.jpg) |
| 18 | Filters sheet | Delivery, occasion, price range, preparation time | [buyer-18-filters](../design/screens/buyer-18-filters.jpg) |
| 19 | Favourites | Products and families; flags items that no longer ship to the buyer's city | [buyer-19-favorites](../design/screens/buyer-19-favorites.jpg) |
| 20 | Addresses | Default address; addresses hidden from families 30 days after the order | [buyer-20-addresses](../design/screens/buyer-20-addresses.jpg) |
| 21 | Write a review | Stars, quick tags, text, photo; shown with first name and city | [buyer-21-write-review](../design/screens/buyer-21-write-review.jpg) |
| 22 | Report a problem | Reason, details, photo (required for food); money held meanwhile | [buyer-22-report-a-problem](../design/screens/buyer-22-report-a-problem.jpg) |
| 23 | Dispute case | Timeline: report, family reply, Nawl decision, refund; accept an offer or escalate | [buyer-23-dispute-case](../design/screens/buyer-23-dispute-case.jpg) |
| 24 | Policy page | Template for returns, terms, privacy, shipping; final text with a legal advisor | [buyer-24-policy-page](../design/screens/buyer-24-policy-page.jpg) |
| 25 | Cookie consent (separate statistics and ads switches, off by default) | Necessary only or accept all; analytics off by default | [buyer-25-cookie-consent](../design/screens/buyer-25-cookie-consent.jpg) |
| 26 | Install the app (PWA) | Install sheet after the second visit; iPhone "Add to Home Screen" hint | [buyer-26-install-app-pwa](../design/screens/buyer-26-install-app-pwa.jpg) |
| 27 | Offline | Cart kept, reloads when the connection returns | [buyer-27-offline](../design/screens/buyer-27-offline.jpg) |
| 28 | Welcome | First open: photo hero, three promises (verified families, money held until receipt, talk to the family), city choice | [buyer-28-welcome](../design/screens/buyer-28-welcome.jpg) |
| 29 | Nawl Guarantee | The money's journey in five steps, report and refund time limits, how families are verified, safety rules | [buyer-29-nawl-guarantee](../design/screens/buyer-29-nawl-guarantee.jpg) |
| 30 | Chat options | Visit store, custom request, mute, report (access is logged), block | [buyer-30-chat-options](../design/screens/buyer-30-chat-options.jpg) |
| 31 | Custom request | Occasion, idea, quantity, date, budget band, inspiration photo; nothing is paid now | [buyer-31-custom-request](../design/screens/buyer-31-custom-request.jpg) |
| 32 | Order placed | Small celebration, what each family does next and when, guarantee, install prompt | [buyer-32-order-placed](../design/screens/buyer-32-order-placed.jpg) |
| 33 | My orders | Current and previous; track, message, cancel, rate, order again | [buyer-33-my-orders](../design/screens/buyer-33-my-orders.jpg) |
| 34 | Cancel part of an order | Confirm dialog with refund amount and reason; only before the family ships | [buyer-34-cancel-order](../design/screens/buyer-34-cancel-order.jpg) |
| 35 | Sign in with password | Error state with remaining attempts and lockout; switch to OTP; forgot password | [buyer-35-sign-in-password](../design/screens/buyer-35-sign-in-password.jpg) |
| 36 | Forgot password | OTP boxes, resend timer, live password rules, signs out other devices | [buyer-36-forgot-password](../design/screens/buyer-36-forgot-password.jpg) |
| 37 | Add address | Map pin, Saudi short national address fills the rest, recipient, field error example | [buyer-37-add-address](../design/screens/buyer-37-add-address.jpg) |
| 38 | Delete account | What is deleted and what the law keeps, open orders first, type to confirm | [buyer-38-delete-account](../design/screens/buyer-38-delete-account.jpg) |
| 39 | No search results | Suggestions, other cities, "Order it custom" from local families | [buyer-39-no-results](../design/screens/buyer-39-no-results.jpg) |
| 40 | Server error | Nothing was charged, retry, support code | [buyer-40-server-error](../design/screens/buyer-40-server-error.jpg) |
| 41 | Maintenance | Cart and chats are kept | [buyer-41-maintenance](../design/screens/buyer-41-maintenance.jpg) |
| 42 | Help | Search, four topics, FAQ, talk to the Nawl team with reply hours | [buyer-42-help](../design/screens/buyer-42-help.jpg) |
| 43 | Sold out | "Tell me when it's back" by WhatsApp or in-app, two-hour head start, other products from the family | [buyer-43-sold-out](../design/screens/buyer-43-sold-out.jpg) |
| 44 | Pre-order | Order-by and ship-from dates, remaining quantity, price tiers, instalment message, full refund if shipping is late | [buyer-44-pre-order](../design/screens/buyer-44-pre-order.jpg) |
| 45 | Repeat order | Reminder every week, two weeks or month; confirmed by one tap, never charged automatically | [buyer-45-repeat-order](../design/screens/buyer-45-repeat-order.jpg) |
| 46 | Payment pending | Shown while the gateway confirms; tells the buyer not to pay twice | [buyer-46-payment-pending](../design/screens/buyer-46-payment-pending.jpg) |

## Buyer on desktop

| # | Screen | Image |
|---|---|---|
| 1 | Home: header with search and "Delivers to", hero, products for your city, trust points, footer | [desktop-01-home](../design/screens/desktop-01-home.jpg) |
| 2 | Product: gallery, delivery box, add to cart, ask the family, family card | [desktop-02-product](../design/screens/desktop-02-product.jpg) |
| 3 | Category: filters sidebar, sub-category chips, 4-column grid, pagination, custom-order hint | [desktop-03-category](../design/screens/desktop-03-category.jpg) |
| 4 | Cart: grouped by family with shipping each, sticky summary, payment marks, guarantee | [desktop-04-cart](../design/screens/desktop-04-cart.jpg) |
| 5 | Checkout: numbered sections (delivery, gift, payment), sticky order summary with Apple Pay | [desktop-05-checkout](../design/screens/desktop-05-checkout.jpg) |
| 6 | My orders: account sidebar, orders table with actions, report window note | [desktop-06-my-orders](../design/screens/desktop-06-my-orders.jpg) |
| 7 | City page for search and ads: «معمول بيتي في الرياض», trust points, products, local text, questions | [desktop-07-city-page](../design/screens/desktop-07-city-page.jpg) |

## Family dashboard

| # | Screen | What it solves | Image |
|---|---|---|---|
| 1 | Join | Benefits, earnings calculator (15% commission plus VAT on it, ADR 0017), what documents are needed | [vendor-01-join-and-calculator](../design/screens/vendor-01-join-and-calculator.jpg) |
| 2 | Registration | 4 steps, document upload with "What is this?", finish later | [vendor-02-registration](../design/screens/vendor-02-registration.jpg) |
| 3 | Review status | Decision deadline shown as a time, what to do meanwhile, rejection reason and resubmit | [vendor-03-review-status](../design/screens/vendor-03-review-status.jpg) |
| 4 | Home | Getting-started checklist, today's KPIs, today's orders | [vendor-04-home-checklist](../design/screens/vendor-04-home-checklist.jpg) |
| 5 | Add product | Photos, description template, price, preparation time, weekly quantity, shipping per city; options with their own price and stock; food information (ingredients, allergens, shelf life, storage); parcel type (standard, fragile, liquids, chilled in own city only); accept custom orders | [vendor-05-add-product](../design/screens/vendor-05-add-product.jpg) |
| 6 | Order detail | Buyer notes from chat, earnings after commission, one "Shipped" button | [vendor-06-order-detail](../design/screens/vendor-06-order-detail.jpg) |
| 7 | Wallet | Available, held until delivery, on the way; statement | [vendor-07-wallet](../design/screens/vendor-07-wallet.jpg) |
| 8 | Settings | Vacation mode, shipping fees per city, notifications, bank account; helpers without wallet access; optional VAT number (ADR 0015) | [vendor-08-settings-vacation](../design/screens/vendor-08-settings-vacation.jpg) |
| 9 | Orders list | To prepare, shipped, completed, problems; grouped by ship day | [vendor-09-orders](../design/screens/vendor-09-orders.jpg) |
| 10 | Products list | Published, in review, needs changes (with the team's note), drafts, weekly stock | [vendor-10-products](../design/screens/vendor-10-products.jpg) |
| 11 | Reviews | Rating summary and reply to each review | [vendor-11-reviews](../design/screens/vendor-11-reviews.jpg) |
| 12 | Reports | Sales, net earnings, orders per week, best sellers | [vendor-12-reports](../design/screens/vendor-12-reports.jpg) |
| 13 | Messages | Inbox from the family side, with a reminder not to share numbers | [vendor-13-messages](../design/screens/vendor-13-messages.jpg) |
| 14 | Answer a dispute | Buyer's report and photo, held amount, four answers, evidence | [vendor-14-answer-a-dispute](../design/screens/vendor-14-answer-a-dispute.jpg) |
| 15 | Registration step 1 | Name, phone with OTP, password, terms | [vendor-15-registration-step-1](../design/screens/vendor-15-registration-step-1.jpg) |
| 16 | Registration step 3 | IBAN with name match and error example, encryption note, finish later; first-degree relative account with proof | [vendor-16-registration-step-3-bank](../design/screens/vendor-16-registration-step-3-bank.jpg) |
| 17 | Registration step 4 | Review every step and submit; decision within 48 hours | [vendor-17-registration-step-4-submit](../design/screens/vendor-17-registration-step-4-submit.jpg) |
| 18 | Change bank account | New IBAN, OTP, payouts held 72 hours, alert to the old contact | [vendor-18-change-bank-account](../design/screens/vendor-18-change-bank-account.jpg) |
| 19 | Cancellation and return requests | Reply deadlines, approve or decline with reason, open the dispute | [vendor-19-cancellations-and-returns](../design/screens/vendor-19-cancellations-and-returns.jpg) |
| 20 | Chat with offers | Progress photo, sent offer with status, safety note, quick replies, "Custom offer" button | [vendor-20-chat-with-offers](../design/screens/vendor-20-chat-with-offers.jpg) |
| 21 | Send a custom offer | Title, details, price, delivery date, validity; net after 15% commission and its VAT | [vendor-21-send-offer](../design/screens/vendor-21-send-offer.jpg) |
| 22 | Discount codes | Percent or fixed, minimum order, use limit, expiry; paid from the family's share | [vendor-22-discount-codes](../design/screens/vendor-22-discount-codes.jpg) |
| 23 | Products from a file | Excel template, row-by-row errors, send valid rows for review | [vendor-23-products-from-file](../design/screens/vendor-23-products-from-file.jpg) |
| 24 | Print order | Packing slip, food label (ingredients, allergens, dates, licence number), gift card | [vendor-24-print-order](../design/screens/vendor-24-print-order.jpg) |
| 25 | Invoices and documents | Commission tax invoices, statement export, documents with expiry | [vendor-25-invoices-and-documents](../design/screens/vendor-25-invoices-and-documents.jpg) |
| 26 | Store profile | Cover, photo, name, tagline, story, kitchen photos | [vendor-26-store-profile](../design/screens/vendor-26-store-profile.jpg) |

## Nawl admin (desktop)

| # | Screen | Image |
|---|---|---|
| 1 | Family applications with 48-hour timer, approve or reject with a reason | [admin-01-family-applications](../design/screens/admin-01-family-applications.jpg) |
| 2 | Chat reports: opening a conversation is logged | [admin-02-chat-reports](../design/screens/admin-02-chat-reports.jpg) |
| 3 | Payment webhook log: duplicates ignored, bad signatures rejected, reconciliation | [admin-03-payment-webhook-log](../design/screens/admin-03-payment-webhook-log.jpg) |
| 4 | Dashboard: sales, orders, checkout completion, active families, review deadlines met, what needs attention | [admin-04-dashboard](../design/screens/admin-04-dashboard.jpg) |
| 5 | Product review: flags such as medical claims, publish, return with a note, reject | [admin-05-product-review](../design/screens/admin-05-product-review.jpg) |
| 6 | Disputes: both sides' evidence, logged chat access, decision with a reason | [admin-06-disputes](../design/screens/admin-06-disputes.jpg) |
| 7 | Payouts: matched balance, 72-hour hold after a bank account change | [admin-07-payouts](../design/screens/admin-07-payouts.jpg) |
| 8 | Commission and VAT: default rate, hold days, VAT from the country configuration | [admin-08-commission-and-vat](../design/screens/admin-08-commission-and-vat.jpg) |
| 9 | Notification templates: per event and channel, WhatsApp approval status, preview | [admin-09-notification-templates](../design/screens/admin-09-notification-templates.jpg) |
| 10 | Users and roles: 2FA required, least privilege | [admin-10-users-and-roles](../design/screens/admin-10-users-and-roles.jpg) |
| 11 | Audit log: money, permissions and data access, append-only | [admin-11-audit-log](../design/screens/admin-11-audit-log.jpg) |
| 12 | Families: status filters, response time, store summary, suspend with a reason (logged) | [admin-12-families](../design/screens/admin-12-families.jpg) |
| 13 | Orders: parent with children, gateway match, late orders, refund needs the finance role | [admin-13-orders](../design/screens/admin-13-orders.jpg) |
| 14 | Categories and launch cities: show or hide, waves, average shipping | [admin-14-categories-and-cities](../design/screens/admin-14-categories-and-cities.jpg) |
| 15 | Home banners: schedule, mobile and desktop images, alt text, internal links only | [admin-15-home-banners](../design/screens/admin-15-home-banners.jpg) |
| 16 | Payment gateway: test mode, provider, keys never shown, webhook secret rotation, methods | [admin-16-payment-gateway](../design/screens/admin-16-payment-gateway.jpg) |
| 17 | Finance: reconciliation with the gateway, Tabby and Tamara; VAT on commission; export | [admin-17-finance](../design/screens/admin-17-finance.jpg) |
| 18 | Buyers and PDPL data requests | [admin-18-buyers](../design/screens/admin-18-buyers.jpg) |
| 19 | Nawl campaigns and coupons | [admin-19-campaigns](../design/screens/admin-19-campaigns.jpg) |
| 20 | Support inbox with saved replies | [admin-20-support](../design/screens/admin-20-support.jpg) |
| 21 | SEO: indexed pages, issues to fix, title templates, what is never indexed | [admin-21-seo](../design/screens/admin-21-seo.jpg) |
| 22 | Ads and tracking: consent rate, server-side events, platform connections, UTM builder | [admin-22-ads-and-tracking](../design/screens/admin-22-ads-and-tracking.jpg) |

Figures in the admin screens are design examples, not real data.

## Components

Buttons (one primary per screen, 48 px high), status badges (always a word, colour only helps), filter chips, fields with helper and error text, product card (4:5 image), chat bubbles (mine on the left in fuwwa, theirs on the right), notification row and bell counter, switches, step bar, and the two mobile tab bars. See [components-and-microcopy](../design/screens/components-and-microcopy.jpg).

## Interaction states

[states-and-interaction](../design/screens/states-and-interaction.jpg): skeleton loading (no spinners, stops with reduced motion), chat loading and typing, toasts with undo, buttons (default, keyboard focus, busy, disabled), fields (default, focus, error with icon and text, valid), confirm dialog, bottom sheet, offline banner, empty states and a contrast table. Contrast is checked with `python3 scripts/contrast.py`; every text pair passes WCAG AA.

## When an external service fails

[integration-states](../design/screens/integration-states.jpg): OTP not received (WhatsApp or voice call), instalments declined, gateway partly down, National Address check down, WhatsApp not delivered (SMS fallback), tracking stale, courier refuses a parcel, e-invoice not cleared, refund of an instalment order. Details in [architecture/integrations.md](architecture/integrations.md).

## Microcopy

Plain Modern Standard Arabic, short, says what happened and what to do next. Families are addressed in the feminine; buyers in a neutral form.

| Situation | Arabic copy |
|---|---|
| Add to cart | أضف إلى السلة |
| Checkout | إتمام الطلب ← ادفع ٣٨٥ ر.س |
| Payment failed | لم يكتمل الدفع، ولم يُخصم أي مبلغ. جرّب بطاقة أخرى أو Apple Pay. |
| Order from several families | طلبك من أسرتين، وكل أسرة تشحن من بيتها، لذلك تصلك في شحنتين. |
| Payment protection | تُحفظ المبالغ عند نَوْل، ولا تصل للأسرة إلا بعد استلامك. |
| Masked number in chat | أخفينا رقم جوال في رسالة. الدفع والتواصل داخل نَوْل يحميان حقك. |
| Under review | نراجع طلبك الآن. يصلك القرار خلال ٤٨ ساعة، برسالة واتساب وإشعار هنا. |
| Rejected | السبب: صورة الهوية غير واضحة. عدّلي المستند وقدّمي من جديد. |
| Vacation mode | يختفي متجرك من البحث مؤقتًا، وتبقى منتجاتك محفوظة. |
| Empty cart | سلتك فارغة. ابدأ من الأسر التي تشحن لمدينتك هذا الأسبوع. |
| 404 | لم نجد هذه الصفحة. ربما أُخفي المنتج أو تغيّر الرابط. |
| Server error | حدث خطأ من جهتنا. أعد المحاولة بعد قليل، ولم نفقد شيئًا من سلتك. |
| Cookies | نستخدم ملفات ضرورية لتعمل السلة والدخول. الإحصائية اختيارية. |
| WhatsApp: shipped | شُحن طلبك #١٠٢٤٨ من مطبخ أم فهد. يصلك متوقعًا الثلاثاء. |

## Open decisions that affect the screens

See [sitemap.md](sitemap.md#open-questions-need-a-decision): all five are decided (ADR 0016 and ADR 0018). The commission is 15% (ADR 0017).
