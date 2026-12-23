# Advertising and tracking

What has to be in place before Nawl spends on ads, so every riyal can be measured and the site obeys the privacy law. Admin screen: "Ads and tracking" (AMarketing). Checked by [`scripts/check_ads.py`](../scripts/check_ads.py).

## 1. Two audiences, two funnels

| Funnel | Audience | Landing page | Goal event |
|---|---|---|---|
| Buyers | People in a launch city looking for home-made food, gifts, incense, embroidery | City pages (`/الرياض/معمول`, design: DCity), product pages, seasonal pages | `purchase` |
| Families | Women and families who make products at home | Join page with the earnings calculator (15% commission shown) | `sign_up_family`, then `family_approved` |

## 2. Channels to start with

Snapchat, Instagram (Meta), TikTok and Google Search. Start small on each with the same events, then move budget to what produces `purchase` at the lowest cost. Google Search covers people who already know what they want («معمول بيتي الرياض»); the social channels create demand with the families' real stories and photos.

## 3. Events (one list for every platform)

| Event | When it fires | Sent from | Parameters |
|---|---|---|---|
| `view_item` | Product page opens | Browser (after consent) | product id, price, category, family id |
| `add_to_cart` | Product added | Browser | product id, quantity, value |
| `begin_checkout` | Checkout opens | Browser | value, items |
| `purchase` | **Only after the payment is confirmed on the server** (gateway, Tabby or Tamara webhook or server check) | Server (Conversions API / Events API / Measurement Protocol) with the same event id as the browser, for de-duplication | order id, value, currency, items, payment method |
| `sign_up_family` | Registration sent for review | Browser + server | category, city |
| `family_approved` | Admin approves | Server | category, city |

Value is the order total including shipping, in SAR. Refunded orders are sent back as refunds where the platform supports it.

## 4. Consent and privacy (PDPL)

- Advertising cookies and pixels are **off until the visitor turns them on** in the cookie banner (design: Cookies, now with a separate "Ads" switch).
- Server-side events are sent only for visitors who consented; the phone number or email is normalised and hashed with SHA-256 before it leaves Nawl. Names, addresses and anything about families' personal lives are never sent.
- Families' photos and names are used in ads only with the family's written consent (a checkbox in the store profile, stored with the date).
- The privacy policy lists each platform and what is sent.

## 5. Campaign links (UTM)

`utm_source` = platform (`snapchat`, `meta`, `tiktok`, `google`), `utm_medium` = `paid_social` or `cpc`, `utm_campaign` = `{audience}_{city}_{season}` (for example `buyers_riyadh_ramadan27`), `utm_content` = creative name. The admin screen has a link builder that enforces this format; UTM parameters never create new indexable URLs (canonical, see [seo.md](seo.md)).

## 6. Creative rules

- Real families and real products only; no invented reviews, ratings or "sold" counts.
- Every claim on price, delivery time or the guarantee must match the site on the day the ad runs.
- Seasonal calendar: Ramadan and Eid creatives ready 6 weeks before; wedding season and National Day on the calendar.
- Influencers paid to promote Nawl must hold the Saudi advertising licence (Mawthooq) issued by the media regulator; ask for it before signing.

## 7. What to measure every week

Cost per `purchase` per channel and city, return on ad spend, share of buyers who come back within 60 days, cost per approved family, consent rate. The admin screen shows consent rate and server-event health next to the platform reports.

## 8. Build checklist

- [ ] Consent manager with separate statistics and ads switches; nothing loads before consent.
- [ ] Browser tags for the four platforms through Nawl's own small loader after consent; no tag manager, never on payment, account, dashboard or admin pages (performance budget 2a).
- [ ] Server-side `purchase`, `sign_up_family`, `family_approved` with event ids for de-duplication.
- [ ] Hashing of phone and email; no other personal data.
- [ ] UTM link builder in admin; UTM stored on the order for reporting.
- [ ] City pages and the Join page pass the performance budget (ads send people to them on phones).
- [ ] Test purchase seen once (not twice) in every platform's event manager.
