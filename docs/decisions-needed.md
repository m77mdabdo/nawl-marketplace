# Decisions needed before the build

Two architecture decisions are still **Proposed** because they depend on a contract, not on design: where production runs (ADR 0010) and who moves the families' money (ADR 0004). This page sets out the options as of 23 December 2026 so the owner can decide. Prices are not listed: they need quotes.

## 1. Production hosting in Saudi Arabia (ADR 0010)

Requirement: servers, database, file storage and backups inside Saudi Arabia (PDPL, and SDAIA's draft storage-in-Kingdom rule), PHP 8.2+, MySQL 8, Redis, daily backups kept in the Kingdom.

| Option | Saudi region | Status today | For Nawl | Against |
|---|---|---|---|---|
| Oracle Cloud | Riyadh (`me-riyadh-1`) and Jeddah (`me-jeddah-1`) | Live; bought directly from Oracle | Two Saudi regions (backups can sit in the second); managed MySQL | One availability domain per region; heavier to run than a VPS |
| Google Cloud | Dammam (`me-central2`) | Live; sold in Saudi Arabia through the local partner CNTXT | Three zones; managed MySQL (Cloud SQL) | Buying goes through the partner |
| Alibaba Cloud (operated by SCCC) | Riyadh | Live | Local operator | Smaller WordPress community and documentation |
| Microsoft Azure | Saudi Arabia East | Announced for November 2026 | Managed MySQL | Confirm the services Nawl needs are live in that region before choosing |
| AWS | Saudi Arabia | Announced for December 2026 | Widest service list | Confirm it is open and which services it has before choosing |
| Hostinger VPS (the current server) | None: VPS locations are in Europe and Asia, not Saudi Arabia | Live | Cheap, already in use | Does not meet the requirement: **staging with fake data only** |

**Recommendation:** shortlist Oracle Cloud Riyadh and Google Cloud Dammam (both live today), ask each for a quote for: 4 vCPU / 8 GB app server (chat polling needs the headroom until load tests say otherwise, performance budget section 4), managed MySQL 8, Redis, 200 GB object storage, backups in the Kingdom. Keep Hostinger for staging. Decide when the two quotes are in.

**Owner's decision:** ☐ Oracle ☐ Google ☐ other: ______ · date: ______

## 2. Collecting and paying out money (ADR 0004)

Requirement: a licensed provider holds and moves the money; Nawl's ledger decides when a family's share is released (after receipt, ADR 0004 and the Nawl Guarantee). Families must not be paid at checkout, or buyer protection is lost.

| Option | How money moves | For | Against |
|---|---|---|---|
| **A. Moyasar for Platforms** | Each approved family becomes a sub-merchant after e-KYC; Nawl instructs payouts through the payout API when the ledger releases the money | Saudi, supervised by SAMA, already the planned gateway (ADR 0005); onboarding, splits and payouts in one place | Contract and fees unknown; must confirm payouts can wait for Nawl's release instruction |
| B. Split at checkout (any gateway) | The gateway pays the family's share right away | Simple | Pays before delivery: removes the guarantee. Rejected in ADR 0004 |
| C. Collect into Nawl's bank account, pay families by bank transfer | Nawl holds the money | No platform contract | Holding others' money may be a regulated activity; manual errors. Rejected in ADR 0004 |

**Recommendation:** option A. Questions for Moyasar's sales team before signing:

1. Can each family be a sub-merchant, with Nawl's commission as the platform fee?
2. Can payouts be held and released per order by API, after the buyer confirms receipt?
3. Do Tabby and Tamara payments settle through the same account, or separately (ADR 0019)?
4. What e-KYC documents do they need from a productive family or a freelance-document holder?
5. Fees per transaction, per payout and per sub-merchant.

**Owner's decision:** ☐ A ☐ other: ______ · date: ______

## 3. VAT registration of Nawl at launch

Nawl charges 15% commission. If Nawl is VAT-registered, it adds 15% VAT on that commission and must issue compliant electronic commission invoices from the first one (ZATCA phase 1); if it is not, it must not add VAT. Registration is mandatory above SAR 375,000 of taxable supplies a year and optional from SAR 187,500.

| Option | Effect on families | Effect on the build |
|---|---|---|
| A. Registered from launch | Keep 82.75 SAR of a 100 SAR sale | ZATCA phase 1 invoices at launch (part of task 39 moves into the launch version) |
| B. Not registered until the threshold | Keep 85.00 SAR of a 100 SAR sale | VAT switch off in the country settings; screens show commission without VAT |

**Built as a switch** (`vat.platform_registered`, admin → Commission and VAT), **on (A) by default**, so either answer needs no rework. Still to do: confirm with an accountant before the pilot, then set the switch.

When these are decided, set ADR 0004 and ADR 0010 to **Accepted** with the chosen provider.

## Sources

- [Hostinger: server locations by plan](https://www.hostinger.com/support/1583267-parameters-and-limits-of-hostinger-mail/)
- [Saudi Arabia cloud regions as of July 2026](https://vision2030.ai/sectors/technology/saudi-arabia-cloud-regions/)
- [Oracle Cloud Riyadh region](https://www.oracle.com/sa/cloud/cloud-regions/riyadh/)
- [Microsoft: Saudi Arabia East available November 2026](https://news.microsoft.com/source/emea/2026/08/microsoft-announces-saudi-arabia-east-datacenter-region-will-be-available-in-november-2026/)
- [AWS: Saudi region on track for December 2026](https://www.aboutamazon.com/news/aws/aws-cloud-region-saudi-arabia)
- [Moyasar: marketplaces and platforms](https://moyasar.com/en/solutions/platforms-and-marketplaces/)
