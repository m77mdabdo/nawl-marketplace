# ADR 0018: Food documents per country

- **Status:** Accepted
- **Date:** 2026-12-22

## Decision

Families selling food must provide, before their first food product is published: the country's home or productive-family registration with a food activity, a valid health certificate for every person who prepares the food, and any home-kitchen food permit the country requires. Every food product carries a printed label (ingredients, allergens, production date, shelf life, licence number). In Saudi Arabia at launch this means the productive-family certificate or freelance document with a food activity, plus the health certificate (and a Balady home licence where the city requires it).

The list lives in the `Country` configuration (`food_documents`), researched in [food-safety-by-country.md](../../compliance/food-safety-by-country.md). Expiry dates trigger a reminder 30 days before and hide food products on the day.

## Consequences

- Registration step 2, the product form and the admin applications screen show these documents.
- A new scheduled job checks expiries daily.
- Each new country needs its row checked with the authority before launch (wave 2 and 3 rows are research, not confirmed).
