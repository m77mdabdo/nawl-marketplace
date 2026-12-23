# ADR 0010: Host production in Saudi Arabia

- **Status:** Proposed: provider to be chosen
- **Date:** 2026-12-22

Options and the questions to settle it: [decisions-needed.md](../../decisions-needed.md).

## Context

Most users are in Saudi Arabia; latency matters for the budget. The PDPL restricts transfers of personal data outside the Kingdom, and SDAIA's October 2026 draft amendments propose a storage-in-Kingdom rule.

## Decision

Run production servers, database, object storage and backups in a Saudi data centre region. Shortlist providers with Saudi regions and compare price, managed MySQL and backups. Staging may run elsewhere only with fake data.

## Consequences

- Simpler PDPL position and lower latency.
- Fewer provider choices and possibly higher cost than a generic VPS.
- Third-party processors (gateway, WhatsApp, email) are listed in the privacy policy and checked for transfer conditions.

## Alternatives considered

- The existing Hostinger VPS: cheap and familiar; acceptable only if its data centre location meets the rule above, otherwise for staging only.
