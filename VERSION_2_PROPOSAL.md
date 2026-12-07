# Motologic Version 2 Project Proposal: User Engagement

## Problem
Registered users are not engaging with their accounts after signing up.

## Findings (current state)
- Stack: Laravel + React/Inertia. Features: cars, oil-change logs, mileage updates, AI oil suggestions, basic dashboard, in-app notifications, road-trip routes, blog.
- The only re-engagement loop is the daily 08:00 `oil-changes:check` email.
- Cars with no logged oil change are skipped, so those users get no reminders.
- The dashboard shows only three counts: total, overdue and due soon.
- No onboarding guidance (registration auto-verifies the email).
- No lifecycle emails (welcome, inactivity, digest).
- Trips and maintenance are disconnected.
- The `plan` field exists, but premium has little visible value.

## Proposed Work

### Phase 1: Quick wins
- Dashboard onboarding checklist with a progress bar: add a car, log the last oil change, set the mileage, join a route.
- Lifecycle emails: welcome, "finish setting up your car" (day 2), and inactivity nudge (30 days).
- Monthly odometer-update nudge that links to the mileage form.
- Reminder for cars that have no oil change logged yet.

### Phase 2: Reasons to return
- More maintenance types with reminders: tires, brakes, battery, registration, insurance, inspection, filters.
- Cost and fuel tracking, with spend per car, cost per km, and monthly and yearly charts.
- Car health score (0-100) per car.
- Document vault (receipts, registration, insurance) with expiry reminders.
- Monthly report email: km driven, spend, next service due.
- Web Push and SMS reminders.

### Phase 3: Gamification and growth
- Streaks and badges ("On-time servicer", "First trip", "Route finisher").
- Trip leaderboards on the dashboard, reusing `TripStandings`.
- Referral rewards (extra car slot or premium trial) via `CarCreationQuota`.
- Shareable "year in review" card.

### Monetization tie-in
Premium bundles: unlimited cars, cost analytics, document storage, SMS reminders and AI suggestions.

## Success Metrics
- Share of registered users who add a car.
- Share of users with a car who log an oil change.
- 7-day and 30-day return rate.
- Email open and click rates, and free-to-premium conversion.

## Open Questions
- Funnel baseline: how many users register but never add a car, and how many add a car but never log an oil change? (Query the database before starting.)
- Which email provider and SMS provider to use?
- Which premium limits to set?
