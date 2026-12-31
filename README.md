<p align="center">
  <img src="brand/logo-pack/1-logo-without-bag/png/full-logo/on-beige/nawl-logo-on-beige-512w.png" width="200" alt="Nawl logo">
</p>

<h1 align="center">Nawl · نَوْل</h1>
<p align="center"><b>Handmade in Arab homes · صنعة البيوت العربية</b></p>

Nawl is an Arabic-first, multi-vendor marketplace where home-based producers (الأسر المنتجة) across the Arab world sell food, crafts, perfume and clothing directly to buyers.

It is built on **WordPress + WooCommerce** with a custom plugin (`nawl-core`) and a block theme (`nawl-theme`), with no third-party marketplace plugin. The project is designed end to end before any code is written: brand, visual identity, user journeys, screens, threat model and architecture.

> Status: **design complete** ([checklist](docs/checklist.md)). The build (phase 7) starts in sandbox mode.

## Roadmap

| # | Phase | Status | Output |
|---|-------|--------|--------|
| 1 | Brand strategy | ✅ Done | [docs/brand-strategy.md](docs/brand-strategy.md) |
| 2 | Visual identity and logo | ✅ Done | [brand/](brand/) |
| 3 | User journeys | ✅ Done (launch decisions set) | [docs/user-journeys.md](docs/user-journeys.md) |
| 4 | Sitemap, wireframes, UI screens | ✅ Done | [docs/sitemap.md](docs/sitemap.md), [docs/ui-screens.md](docs/ui-screens.md), [docs/review.md](docs/review.md) |
| 5 | Threat model, performance budget, ADRs, multi-country architecture | ✅ Done (2 decisions wait for quotes: [decisions-needed.md](docs/decisions-needed.md)) | [docs/architecture/](docs/architecture/) |
| 6 | Final review checklist | ✅ Done: ready to build in sandbox | [docs/checklist.md](docs/checklist.md) |
| 7 | Build: plugin + theme, tests, CI | 🔄 In progress: week 1 done (tasks 1, 2, 3, 4, 27) | [plugins/nawl-core/](plugins/nawl-core/), [themes/nawl-theme/](themes/nawl-theme/) |

## Architecture at a glance

- **Stack:** WordPress, WooCommerce (HPOS), custom plugin `nawl-core` (namespace `Nawl\Core`, REST `nawl/v1`), block theme `nawl-theme`.
- **Marketplace core:** vendor stores, parent/child order split per vendor (Action Scheduler), commissions and VAT, an append-only ledger in integer minor units with a currency (ADR 0003), payouts with row locking.
- **App:** installable Progressive Web App (ADR 0013), no native app at launch.
- **Custom orders:** buyers request made-to-order work in the chat; families answer with a priced offer that is paid through the normal checkout (ADR 0014).
- **Integrations:** payment gateway, Tabby and Tamara instalments (ADR 0019), SMS and WhatsApp, National Address, ZATCA e-invoicing, ad platforms after consent; each with a drawn failure state ([docs/architecture/integrations.md](docs/architecture/integrations.md)).
- **Buyer protection:** the "Nawl Guarantee": money is held until the buyer confirms receipt plus a 48-hour report window.
- **Platform services:** in-app buyer–vendor chat, one notification service (in-app, email, WhatsApp), and idempotent payment webhooks verified per provider, with the payment always re-fetched from the gateway (ADR 0005).
- **Commission:** 15% of the product price (shipping excluded) plus VAT on the commission (ADR 0017).
- **Food safety:** families selling food upload their country's documents with expiry dates; food products hide on the expiry day (ADR 0018).
- **Growth:** SEO rules and city landing pages ([docs/seo.md](docs/seo.md)); ads measured from the server, nothing loads before consent ([docs/ads.md](docs/ads.md)).
- **Launch decisions:** mada, Apple Pay and cards through one Saudi gateway; families ship themselves; vendor applications decided within 48 hours.
- **Security:** roles and capabilities with ownership checks on every action, nonces, sanitised input and escaped output, prepared SQL, rate limiting.
- **Quality:** PHPCS (WordPress standards), PHPStan, PHPUnit, Playwright end-to-end tests. Today, [GitHub Actions](.github/workflows/design-checks.yml) runs 10 design checks on every push: consistency across documents, design copy and dates, commission arithmetic, contrast, dashboards, SEO, ads, estimate, OpenAPI and links.
- **Scope:** Arab world, multi-country and multi-currency ready, launching in one country first.

Full details: [docs/system-design.md](docs/system-design.md).

## Brand

| | |
|---|---|
| Name | نَوْل / Nawl. A traditional loom: many hands, one fabric. |
| Colours | Brown `#302117`, beige `#F3E4C8`, terracotta `#9E4F36`, olive, indigo |
| Type | Noto Naskh Arabic Bold (display and page headings), IBM Plex Sans Arabic (text), Montserrat (wordmark) |
| Logo pack | [brand/logo-pack](brand/logo-pack): SVG and PNG, app icons, favicons, screens, bag mockup |
| Brand book | [brand/brand-book.md](brand/brand-book.md) and design tokens in [brand/tokens.json](brand/tokens.json) |

<p align="center">
  <img src="brand/logo-pack/3-logo-with-bag/png/nawl-bag-on-beige-512w.png" width="260" alt="Nawl shopping bag">
</p>

## Run the code locally

Two ways, same tests:

- **XAMPP, no Docker** (used on the main development Mac): start MySQL in XAMPP, then

  ```bash
  bash scripts/dev/xampp-check.sh
  ```

  It builds a WordPress + WooCommerce site in `htdocs/nawl-dev` (database `nawl_dev`), serves it at http://localhost:8080/nawl-dev/ with PHP's built-in server on the Mac's PHP 8.2+ (`scripts/dev/router.php`) (XAMPP's Apache has PHP 8.1, too old), links `plugins/nawl-core` into it, fetches the WordPress test library and runs PHPCS, PHPStan, unit and integration tests (database `nawl_tests`). Output goes to `.dev-check.log`. Needs `php`, `composer`, `wp` and `git`.
- **wp-env (Docker)**, as in CI: `npm ci && npx wp-env start`, then `npm run test:php`, `npm run lint:php`, `npm run analyse:php`.

Composer scripts: `composer lint`, `composer analyse`, `composer test:unit`, `composer test:integration` (needs `WP_TESTS_DIR`).

## Repository structure

```
docs/
  system-design.md     architecture, data model, flows, REST API, security, performance, task backlog
  user-journeys.md     buyer, vendor and team journeys with risks and screens
  sitemap.md           pages and routes for buyer, family dashboard and admin
  ui-screens.md        wireframes, screens, states, components and microcopy
  review.md            design review of phases 1 to 5: findings and fixes
  review-2.md          senior review 2: speed, quality and fit; 12 findings, 2 critical in the money path
  simulated-test.md    walkthrough of the prototype as 10 fictional home businesses
  simulated-test-100.md  rule-based run with 100 fictional businesses (script: scripts/sim100.py)
  ads.md               ads readiness: events, server-side conversions, consent, UTM, creative rules
  estimate.md          hours, phases and cost of the build at Saudi market rates
  checklist.md         phase 6: what is done, what the build needs, what blocks a real launch
  qa/                  test plan, 25 test scenarios, defect log and test report of the prototype
  decisions-needed.md  options for the two open decisions: hosting in Saudi Arabia and payouts
  seo.md               SEO rules, templates, structured data, build checklist
  dashboard-audit.md   task-based audit of the family and admin dashboards
  simulated-test-10000.md rule-based run with 10,000 businesses (script: scripts/sim10000.py)
  simulated-test-1000.md rule-based run with 1,000 businesses and integration failures (script: scripts/sim1000.py)
  architecture/        threat model, performance budget, multi-country plan, integrations, ADRs
  api/                 OpenAPI 3.1 spec for nawl/v1
  brand-strategy.md    audience, positioning, personality, voice, messaging
plugins/
  nawl-core/           marketplace plugin: schema, money, roles and ownership (PSR-4 in src/, tests in tests/)
themes/
  nawl-theme/          block theme: theme.json built from brand/tokens.json, Arabic first with English
design/
  screens/             rendered wireframes and UI screens
  canvas-project/      source of every screen (HTML artboards and canvas.json)
qa/                    browser test suite for the prototype: journeys, accessibility, RTL, widths, links, performance
scripts/
  dev/                 local check scripts: xampp-check.sh (no Docker), week1-check.sh (wp-env), router.php, demo content
  build_theme_json.py  writes themes/nawl-theme/theme.json from brand/tokens.json (--check in CI)
  subset_fonts.sh      rebuilds the theme's IBM Plex Sans Arabic subsets
  check_consistency.py cross-document checks: third parties, threats, sitemap, data model, API, journeys, open decisions
  contrast.py          WCAG contrast check for the colour pairs used in the screens
  sim100.py            generates and checks the 100 fictional businesses
  sim1000.py           1,000 businesses with integration failure events
brand/
  brand-book.md        visual identity rules
  tokens.json          colour, type, spacing tokens (light and dark)
  logo-pack/           every logo file, by use
```

## Author

**Mohamed Abdo**, Full Stack Developer. [mohamedabdoo.com](https://mohamedabdoo.com)

---

© 2026 Mohamed Abdo. The Nawl name, logo and brand assets are not licensed for reuse.
