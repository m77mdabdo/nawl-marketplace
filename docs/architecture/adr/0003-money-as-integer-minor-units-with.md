# ADR 0003: Money as integer minor units with a currency, in an append-only ledger

- **Status:** Accepted (supersedes the SAR-only DECIMAL rule in system-design.md)
- **Date:** 2026-12-22

## Context

The first design stored money as `DECIMAL(12,2)` SAR and calculated in halalas. Multi-country plans include currencies with three decimal places (Kuwaiti dinar, Bahraini dinar, Omani rial), so "halalas" and two decimals are wrong outside Saudi Arabia.

## Decision

Store every amount in Nawl tables as `BIGINT amount_minor` plus `CHAR(3) currency` (ISO 4217). A helper knows each currency's exponent (SAR 2, AED 2, KWD 3, BHD 3, OMR 3, QAR 2, EGP 2). The ledger is append-only: corrections are new rows; balance = last `balance_after` per vendor and currency.

## Consequences

- No floating point anywhere in money code.
- Reports must never add different currencies; each country install has one currency anyway (ADR 0011).
- Migration: rename `amount` columns before the first release, not after.

## Alternatives considered

- Keep DECIMAL per currency: works, but rounding rules leak into SQL.
- A money library (e.g. brick/money): good, can wrap our helper later.
