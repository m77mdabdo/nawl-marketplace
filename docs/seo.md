# SEO

How Nawl gets found in Google for Arabic searches like «معمول بيتي الرياض» or «بخور منزلي». Built into the theme and `nawl-core`; settings in the admin "SEO" screen (ASeo). Checked by [`scripts/check_seo.py`](../scripts/check_seo.py).

## 1. Decisions

| # | Topic | Decision |
|---|---|---|
| S1 | SEO plugin | One SEO plugin (Rank Math or Yoast) for titles, meta, sitemaps and redirects. `nawl-core` adds Product, store and breadcrumb data through the plugin's schema filters, so there is **one** JSON-LD graph per page, never two. |
| S2 | Language | Arabic only at launch: `<html lang="ar" dir="rtl">`, `hreflang="ar-SA"` plus `x-default`. English pages get `en-SA` when they exist (ADR 0016). |
| S3 | URLs | Arabic, short, no stop words, lowercase Latin for store handles. Product: `/p/معمول-تمر-بالسمن`; category: `/c/معمول-وكليجا`; store: `/s/umm-fahd`; city page: `/الرياض/معمول`. Never change a published URL without a 301. |
| S4 | Indexable pages | Home, categories, products, family stores, city × category pages, guarantee, help and policy pages. |
| S5 | Not indexed | Cart, checkout, account, chat, search results, filtered URLs with parameters (`?sort=`, `?price=`), private custom-offer products (ADR 0014), thank-you pages. `noindex,follow` plus excluded from sitemaps; cart and account also blocked in `robots.txt`. |
| S6 | City pages | `/الرياض/معمول` is built only when at least **6 products** from families that deliver to that city exist; below that it is `noindex` so Google does not see thin pages. |
| S6b | One page per URL | Category and home pages are city-neutral in their HTML (the city filter runs after load, performance budget 2b), so search engines and every buyer see the same page; city-specific content lives only on `/{city}/{category}`. |
| S7 | Out of stock and pre-order | Page stays live (200) with `availability` OutOfStock or PreOrder and the "notify me" button. A deleted product returns 301 to its family store. A family on vacation stays indexed. |
| S8 | Families' privacy | No home address, phone or exact pickup point in any page or schema; stores show the city only. No LocalBusiness schema for families. |
| S9 | Images | WebP, max 1600 px, lazy below the fold, `alt` from the product name and what the photo shows (Arabic). The first product photo is preloaded as the LCP image. |
| S10 | Speed | The budgets in [performance-budget.md](architecture/performance-budget.md): LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1 on a mid-range phone. |

## 2. Title and description templates

| Page | Title (≤ 60 characters) | Description (≤ 155) |
|---|---|---|
| Home | نَوْل · منتجات الأسر المنتجة في السعودية | معمول وبخور وتطريز من بيوت سعودية، دفعك محفوظ حتى تستلم. |
| Category | {category} من الأسر المنتجة · نَوْل | {count} منتجًا من {families} أسرة، توصيل إلى {city}. |
| City page | {category} بيتي في {city} · نَوْل | {category} تصنعه أسر في {city}، يصلك خلال {days} أيام. |
| Product | {product} · {family} · نَوْل | {first 120 characters of the description} |
| Family store | {family} · {city} · نَوْل | {tagline}. {count} منتجًا، تقييم {rating}. |

One `<h1>` per page (checked on every buyer screen of the design).

## 3. Structured data

Product page (one graph, built by `nawl-core`):

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Product",
      "name": "معمول تمر بالسمن",
      "image": ["https://nawl.example/media/maamoul-1.webp"],
      "description": "معمول محشو بتمر السكري، معجون بالسمن البلدي.",
      "brand": {"@type": "Brand", "name": "مطبخ أم فهد"},
      "offers": {
        "@type": "Offer",
        "price": "95.00",
        "priceCurrency": "SAR",
        "availability": "https://schema.org/InStock",
        "url": "https://nawl.example/p/معمول-تمر-بالسمن",
        "seller": {"@type": "Organization", "name": "مطبخ أم فهد"}
      },
      "aggregateRating": {"@type": "AggregateRating", "ratingValue": "4.9", "reviewCount": "86"}
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "الرئيسية", "item": "https://nawl.example/"},
        {"@type": "ListItem", "position": 2, "name": "أكل وحلويات", "item": "https://nawl.example/c/أكل-وحلويات"},
        {"@type": "ListItem", "position": 3, "name": "معمول تمر بالسمن"}
      ]
    }
  ]
}
```

Rules: `aggregateRating` only from verified-purchase reviews and only when there are at least 3; pre-order uses `https://schema.org/PreOrder` with `availabilityStarts`; out of stock uses `https://schema.org/OutOfStock`. Home has `Organization` with the logo and `WebSite` with a `SearchAction`. Help has `FAQPage` only for questions shown on the page.

## 4. Sitemaps and crawling

- `sitemap_index.xml` with products, categories, stores and city pages; updated when a product is published, hidden or deleted.
- Private offer products, noindex pages and families under suspension are left out.
- Submit to Google Search Console and Bing Webmaster Tools; watch "Pages" and "Core Web Vitals" weekly.

## 5. Content that brings searches

- Family stories on store pages (written by the family, reviewed).
- Seasonal guides: «دليل معمول العيد», «هدايا الملكة من الأسر»; published 6 weeks before the season so they are indexed in time.
- Product descriptions written by families with a template that asks for ingredients, size and how long it keeps, which are what people search for.

## 6. Checklist for the build (task 17)

- [ ] SEO plugin configured with the templates above; author archives, attachment pages and tag archives off.
- [ ] `nawl-core` schema filters for Product, store and breadcrumbs; no duplicate graphs.
- [ ] Canonical on every page; parameters canonicalise to the clean URL.
- [ ] `noindex` rules from S5 and S6; robots.txt.
- [ ] 301 on slug change and deleted products.
- [ ] Image sizes, WebP, alt text, LCP preload.
- [ ] Search Console and Bing verified; sitemaps submitted.
- [ ] Rich Results Test passes for a product, a pre-order product and a sold-out product.
