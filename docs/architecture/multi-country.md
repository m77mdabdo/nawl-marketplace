# Multi-country architecture

Phase 5. How Nawl grows from Saudi Arabia to other Arab countries without rewriting the core. Decisions: [ADR 0003](adr/0003-money-as-integer-minor-units-with.md) (money), [ADR 0005](adr/0005-a-payment-provider-interface-webhooks-are.md) (payment providers), [ADR 0010](adr/0010-host-production-in-saudi-arabia.md) (hosting), [ADR 0011](adr/0011-one-install-per-country-from-one.md) (one install per country), [ADR 0012](adr/0012-arabic-first-right-to-left-with.md) (language and numbers).

## Rollout

| Wave | Countries | Condition to start |
|---|---|---|
| 1 | Saudi Arabia | Launch decisions in system-design.md |
| 2 | UAE, Kuwait, Bahrain, Oman, Qatar | Saudi install stable for 3 months; local gateway and hosting chosen; legal review per country |
| 3 | Egypt, Jordan and others | Demand from families and buyers; local payment methods and logistics researched |

Families sell and ship inside their own country. Cross-border orders are out of scope until shipping, customs and tax are designed for them.

## What differs by country

Figures checked in December 2026. Tax and privacy rules change; check them again before each country launch.

| Topic | Saudi Arabia | UAE | Kuwait | Bahrain | Oman | Qatar |
|---|---|---|---|---|---|---|
| Currency (minor-unit digits) | SAR (2) | AED (2) | KWD (3) | BHD (3) | OMR (3) | QAR (2) |
| Standard VAT | 15% | 5% | none yet | 10% | 5% | none yet |
| E-invoicing | ZATCA Fatoora live | being rolled out | not announced | pilot | mandatory from 1 April 2027 for large taxpayers, 1 October 2027 for the rest | not announced |
| Local payment methods to support | mada, Apple Pay, cards | cards, Apple Pay | KNET | BenefitPay | cards, local debit | cards, local debit |
| Data-protection law | PDPL (SDAIA) | federal PDPL | sector rules | PDPL | PDPL | PDPL |

Sources for VAT and e-invoicing: PwC GCC indirect tax roundups (Q2 and Q3 2026) and Khaleej Times (2026). Payment methods and privacy laws are planning notes to confirm with the chosen gateway and a local legal advisor.

Since the 2026 amendment of the GCC VAT agreement, each member state sets its own standard rate as long as it is at least 5%, so rates must be data, not constants.

## The `Country` configuration

Everything that differs lives in one object loaded at boot from `nawl-core/config/countries/<code>.php` and overridable in settings. Code asks the object; it never compares country codes.

```php
// Illustrative shape, not final code.
return [
    'code'            => 'SA',
    'currency'        => 'SAR',
    'minor_digits'    => 2,
    'vat'             => [ 'standard' => 1500, 'basis_points' => true, 'vendor_threshold_minor' => 37500000,
                           'platform_registered' => true ],  // admin switch; false = commission without VAT, no e-invoice
    'digits'          => 'arab',              // arab (١٢٣) or latn (123)
    'phone_prefixes'  => [ '+966' ],
    'cities'          => 'config/cities/sa.json',
    'payment'         => [ 'provider' => 'moyasar', 'methods' => [ 'mada', 'applepay', 'creditcard', 'tabby', 'tamara' ] ],
    'einvoicing'      => 'zatca',             // or null
    'hosting_region'  => 'sa',
    'legal_pages'     => [ 'terms', 'privacy', 'returns', 'shipping' ],
    'whatsapp_templates' => 'ar_SA',
    'food_documents'  => [
        [ 'type' => 'home_registration', 'issuer' => 'HRSD / Balady', 'has_expiry' => true,  'per_person' => false ],
        [ 'type' => 'health_certificate', 'issuer' => 'Balady',        'has_expiry' => true,  'per_person' => true  ],
    ],
];
```

| Area in code | What it reads from `Country` |
|---|---|
| Money helper | currency, minor digits, formatting, digit style |
| Commission and VAT calculator | VAT rate, vendor registration threshold |
| Checkout | payment provider and methods |
| Registration | phone prefixes, required documents, food documents ([compliance/food-safety-by-country.md](../compliance/food-safety-by-country.md)) |
| Shipping | city list for per-city fees |
| Invoices | e-invoicing adapter or none |
| Notifications | WhatsApp template language and names |
| Privacy | retention periods, breach contact, legal page set |

## What stays the same everywhere

Order split, ledger, payouts logic, chat, notification service, REST API, blocks and theme, design system, tests and CI. One release goes to every country install; a country only changes its configuration.

## Deployment shape

```mermaid
flowchart TB
  CI[GitHub Actions: tests, PHPCS, PHPStan, Lighthouse] --> REL[Release: nawl-core + nawl-theme]
  REL --> SA[sa install: Saudi region]
  REL --> AE[ae install: UAE region]
  REL --> KW[kw install: Kuwait or nearest allowed region]
  SA --- DBSA[(DB + backups in SA)]
  AE --- DBAE[(DB + backups in AE)]
  KW --- DBKW[(DB + backups)]
```

Each install has its own database, uploads, secrets and gateway account. A small shared landing page lets visitors pick a country.

## Changes this causes now (before any code)

1. **Money columns** become `amount_minor BIGINT` + `currency CHAR(3)` (ADR 0003). The system-design data model is updated before task 9.
2. **No hard-coded SAR, 15%, +966 or Saudi cities** anywhere in code or templates. A PHPCS custom sniff or grep check in CI flags them outside `config/`.
3. **Payment provider interface** from the first gateway integration (ADR 0005).
4. **City list as data**, so shipping fees and the "delivers to your city" filter work for any country.
5. **Copy** in the screens avoids country-only words where a neutral word exists; country-specific text (currency, legal names) comes from configuration.

## Open questions

- Which gateway covers each GCC country with sub-merchant payouts (ADR 0004)?
- Does each country require families to hold a home-business licence, and which documents prove it?
- Hosting regions available per country, and whether a nearby region is allowed where none exists locally.
- English at launch in the UAE, where many buyers are not Arabic speakers?
