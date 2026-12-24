# Final review checklist (phase 6)

**Verdict (23 December 2026): ready to start the build in sandbox mode.** Nothing below blocks writing code. 12 items block a real launch; they wait on contracts, the authorities or real people, not on design. Every item names its evidence; `scripts/check_consistency.py` checks that each linked file exists and that the open items match the open ADRs.

Status: **Done** (evidence linked) · **Planned** (backlog task that does it) · **Owner** (Mohamed's decision or contract).

## A. Design is complete (phases 1 to 5)

| # | Item | Status | Evidence |
|---|---|---|---|
| A1 | Brand strategy, name, voice | Done | [brand-strategy.md](brand-strategy.md) |
| A2 | Logo pack, colours, type, tokens | Done | [brand/](../brand/), [tokens.json](../brand/tokens.json) |
| A3 | Buyer, family, team, returns, custom order, food documents, instalments and pre-order journeys | Done | [user-journeys.md](user-journeys.md) |
| A4 | Every designed screen has a route | Done | [sitemap.md](sitemap.md); check G4 |
| A5 | 110 screens with states, components and copy | Done | [ui-screens.md](ui-screens.md), [design/screens/](../design/screens/) |
| A6 | Prototype passes QA round 1: 13 of 13 main journeys, 0 axe violations, no broken links | Done | [qa/test-report.md](qa/test-report.md) |
| A7 | Threat model covers every integration and new feature | Done | [threat-model.md](architecture/threat-model.md); check G2 |
| A8 | Performance budget, with a fixed list of third-party scripts; proven reachable with resized images | Done | [performance-budget.md](architecture/performance-budget.md), [qa/test-report.md](qa/test-report.md) |
| A9 | 20 ADRs: 18 accepted, 2 waiting on contracts | Done | [adr/](architecture/adr/README.md), [decisions-needed.md](decisions-needed.md) |
| A10 | Data model and REST API (53 paths, valid OpenAPI 3.1) | Done | [system-design.md](system-design.md), [openapi.yaml](api/openapi.yaml); check G5, G6 |
| A11 | Commission 15% plus VAT, arithmetic checked on every screen | Done | [ADR 0017](architecture/adr/0017-commission-fifteen-percent.md); `scripts/check_commission.py` |
| A12 | Food documents per country (research) | Done | [food-safety-by-country.md](compliance/food-safety-by-country.md) |
| A13 | SEO and ads readiness | Done | [seo.md](seo.md), [ads.md](ads.md) |
| A14 | Effort and cost estimate, launch scope | Done | [estimate.md](estimate.md) |
| A15 | Design checks run in CI on every push | Done | [design-checks.yml](../.github/workflows/design-checks.yml) |

## B. Ready to start the code (phase 7, week 1)

| # | Item | Status | Evidence |
|---|---|---|---|
| B1 | Backlog ordered, each task with goal, files, requirements, acceptance criteria, tests and dependencies | Done | [system-design.md](system-design.md) (task backlog) |
| B2 | First week: tasks 1 (repo, wp-env, CI), 2 (plugin bootstrap, schema v1), 3 (roles), 4 (theme, tokens, RTL), 27 (money in minor units) | Tasks 1, 2, 3, 27 done; task 4 next | tasks 1, 2, 3, 4, 27 |
| B3 | Local environment: `wp-env` with WooCommerce (CI) and XAMPP without Docker (`scripts/dev/xampp-check.sh`); seeder `wp nawl seed` still to come | Partly done | task 1 done, task 19 |
| B4 | Code standards: PHPCS with WordPress-Extra, PHPStan level 6, PHPUnit; Playwright still to come | Done for PHP | task 1, `.github/workflows/ci.yml` |
| B5 | Money tests first: split, commission, ledger, parallel payouts | Planned | tasks 9, 10, 13, 27 |
| B6 | Payment, Tabby and Tamara in sandbox only until contracts are signed | Planned | tasks 15, 22, 37 |
| B7 | Definition of done (below) agreed | Done | this page |
| B8 | Release 1 is a pilot in Riyadh with invited families: 30 tasks, every P0 task included | Done | [estimate.md](estimate.md) (release plan) |
| B9 | Senior review 2: 12 findings fixed, checked by G11 and G12 | Done | [review-2.md](review-2.md) |

## C. Before a real launch (not blocking the code)

| # | Item | Status | Evidence or next step |
|---|---|---|---|
| C1 | GitHub access: commits pushed from the owner's Mac | Done | github.com/m77mdabdo/nawl-marketplace |
| C2 | Production hosting in a Saudi region | Owner | [decisions-needed.md](decisions-needed.md) §1, ADR 0010 |
| C3 | Moyasar platform contract: families as sub-merchants, payouts held until receipt | Owner | [decisions-needed.md](decisions-needed.md) §2, ADR 0004 |
| C4 | Tabby and Tamara merchant accounts | Owner | [ADR 0019](architecture/adr/0019-tabby-and-tamara.md) |
| C5 | SMS, WhatsApp Business provider and ZATCA e-invoicing provider chosen | Owner | [integrations.md](architecture/integrations.md) |
| C6 | Domain and trademark for Nawl checked with the Saudi registry | Owner | [system-design.md](system-design.md) (open decisions) |
| C7 | Food document rules confirmed with Balady and SFDA for Saudi Arabia | Owner | [food-safety-by-country.md](compliance/food-safety-by-country.md) |
| C8 | Terms, privacy, returns and VAT reviewed by a lawyer and an accountant | Owner | policy pages are templates ([ui-screens.md](ui-screens.md), Policy) |
| C9 | Usability sessions with 5 buyers and 5 families; findings fixed | Owner | [qa/usability-sessions.md](qa/usability-sessions.md) |
| C10 | Prototype checked in Firefox and Safari | Planned | [qa/test-plan.md](qa/test-plan.md) |
| C11 | Security, cookies, SEO tags and emails tested on staging | Planned | task 18, [qa/test-plan.md](qa/test-plan.md) |
| C12 | Families' consent to appear in ads stored before any campaign | Planned | [ads.md](ads.md), task 44 |

## Definition of done (every build task)

1. The task's acceptance criteria are met, and its tests are written and run green; the output is pasted in the pull request.
2. Security review: capability and ownership checks, nonces, validation on input and escaping on output, prepared SQL, no secrets in code, uploads limited, rate limits where the threat model asks.
3. Performance: no query inside a loop, indexes for new queries, the page stays inside its budget.
4. RTL and accessibility: the screen matches its design, passes axe, works with a keyboard.
5. PHPCS and PHPStan clean; CI green.
6. Commits authored by Mohamed Abdo only, conventional messages.
7. Anything deleted, migrated on production or deployed to production is asked first.
