# UI screens

Phase 4, steps 2 to 4: wireframes, final screens and components. Arabic first, RTL, mobile first (390 × 844). Built on the Nawl design system ([brand/tokens.json](../brand/tokens.json)): wool ground, one accent (fuwwa `#9E4F36`), IBM Plex Sans Arabic for the interface and Reem Kufi for display headings.

Interactive canvas: https://claude.ai/artifact/DudLUHcaPfdPPBUBTAGFxw · Sitemap: [sitemap.md](sitemap.md)

Screens with product photos use labelled picture slots; real photos come from the families.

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
| 5 | Checkout | Apple Pay, mada, Visa/Mastercard; money held by Nawl until delivery | [buyer-05-checkout](../design/screens/buyer-05-checkout.jpg) |
| 6 | Payment failed | Says nothing was charged and the cart is kept | [buyer-06-payment-failed](../design/screens/buyer-06-payment-failed.jpg) |
| 7 | Order tracking | One timeline per family, chat and "Report a problem", cancel a part before it ships | [buyer-07-order-tracking](../design/screens/buyer-07-order-tracking.jpg) |
| 8 | Messages | Conversations with families, unread counts, reminder to keep payment in Nawl | [buyer-08-messages](../design/screens/buyer-08-messages.jpg) |
| 9 | Chat | Product context bar with "Order", read receipts, masked phone number notice, image attachments | [buyer-09-chat](../design/screens/buyer-09-chat.jpg) |
| 10 | Notifications | New and earlier, mark all as read | [buyer-10-notifications](../design/screens/buyer-10-notifications.jpg) |
| 11 | Notification settings | Per event: in-app, WhatsApp, email; browser push later; security messages always on | [buyer-11-notification-settings](../design/screens/buyer-11-notification-settings.jpg) |
| 12 | Login with OTP | 4-digit code, resend timer, change number, email fallback | [buyer-12-login-otp](../design/screens/buyer-12-login-otp.jpg) |
| 13 | Account | Orders, favourites, addresses, notifications, privacy, delete account | [buyer-13-account](../design/screens/buyer-13-account.jpg) |
| 14 | Empty cart | Points to families that ship to the buyer's city | [buyer-14-empty-cart](../design/screens/buyer-14-empty-cart.jpg) |
| 15 | 404 | Same layout for server error and maintenance | [buyer-15-not-found](../design/screens/buyer-15-not-found.jpg) |

## Family dashboard

| # | Screen | What it solves | Image |
|---|---|---|---|
| 1 | Join | Benefits, earnings calculator (commission rate is a placeholder until decided), what documents are needed | [vendor-01-join-and-calculator](../design/screens/vendor-01-join-and-calculator.jpg) |
| 2 | Registration | 4 steps, document upload with "What is this?", finish later | [vendor-02-registration](../design/screens/vendor-02-registration.jpg) |
| 3 | Review status | Decision deadline shown as a time, what to do meanwhile, rejection reason and resubmit | [vendor-03-review-status](../design/screens/vendor-03-review-status.jpg) |
| 4 | Home | Getting-started checklist, today's KPIs, today's orders | [vendor-04-home-checklist](../design/screens/vendor-04-home-checklist.jpg) |
| 5 | Add product | Photos, description template, price, preparation time, weekly quantity, shipping per city | [vendor-05-add-product](../design/screens/vendor-05-add-product.jpg) |
| 6 | Order detail | Buyer notes from chat, earnings after commission, one "Shipped" button | [vendor-06-order-detail](../design/screens/vendor-06-order-detail.jpg) |
| 7 | Wallet | Available, held until delivery, on the way; statement | [vendor-07-wallet](../design/screens/vendor-07-wallet.jpg) |
| 8 | Settings | Vacation mode, shipping fees per city, notifications, bank account | [vendor-08-settings-vacation](../design/screens/vendor-08-settings-vacation.jpg) |

## Nawl admin (desktop)

| # | Screen | Image |
|---|---|---|
| 1 | Family applications with 48-hour timer, approve or reject with a reason | [admin-01-family-applications](../design/screens/admin-01-family-applications.jpg) |
| 2 | Chat reports: opening a conversation is logged | [admin-02-chat-reports](../design/screens/admin-02-chat-reports.jpg) |
| 3 | Payment webhook log: duplicates ignored, bad signatures rejected, reconciliation | [admin-03-payment-webhook-log](../design/screens/admin-03-payment-webhook-log.jpg) |

Figures in the admin screens are design examples, not real data.

## Components

Buttons (one primary per screen, 48 px high), status badges (always a word, colour only helps), filter chips, fields with helper and error text, product card (4:5 image), chat bubbles (mine on the left in fuwwa, theirs on the right), notification row and bell counter, switches, step bar, and the two mobile tab bars. See [components-and-microcopy](../design/screens/components-and-microcopy.jpg).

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

See [sitemap.md](sitemap.md#open-questions-need-a-decision): English version, guest checkout, launch cities, coupons, and food-safety documents for families selling food. The commission rate in the calculator and order screens is a placeholder.
