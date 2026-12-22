# ADR 0013: Progressive Web App instead of a native app at launch

- **Status:** Accepted
- **Date:** 2026-12-22

## Context

Buyers and families use phones, and the brief talks about an "app" with in-app chat and notifications. A native app means a second codebase (or a cross-platform one), store reviews, store fees on some flows, and slower releases. The screens are already designed mobile first as web pages.

## Decision

Ship Nawl as a Progressive Web App: the same WordPress site, installable to the home screen, with a web app manifest, a service worker, an install prompt and an offline page. Web push is one more channel of the notification service (task 26, P2). If store presence becomes necessary, wrap the PWA (Trusted Web Activity on Android) before any native rewrite.

## Consequences

- One codebase and one release for browser and installed app; every screen in docs/ui-screens.md is already the app.
- The service worker must never cache cart, checkout, account, dashboard, REST or webhook responses.
- iOS shows no install prompt and supports web push only for apps added to the Home Screen, so iOS users get an "Add to Home Screen" hint and WhatsApp stays the main external channel.
- No app-store listing at launch, which can lower discovery; search, social and WhatsApp sharing carry acquisition.

## Alternatives considered

- Native iOS and Android apps: best device integration, two more codebases and store reviews.
- Cross-platform app (Flutter or React Native) over the REST API: one app codebase, still a second product to build and release.
