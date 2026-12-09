---
name: nova-analytics
description: Builds Nova Admin dashboard analytics for visits, visitors, countries, date ranges, years, charts, progress and status summaries with privacy-aware aggregation.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Analytics

## Metric definitions
Before implementation, define each metric precisely: page views, sessions, unique visitors, referrers, top pages, countries and date comparisons. Document deduplication windows, timezone and bot filtering. Do not label page views as unique visitors.

## Collection
- Collect only data needed for the product's stated analytics purpose.
- Minimize personal data and avoid storing full IP addresses unless there is a documented, lawful requirement.
- Consider truncation, hashing with rotation, short retention and aggregation.
- Respect applicable privacy and consent requirements.
- Exclude known bots and internal/admin traffic using documented rules.
- Never expose raw visitor identifiers in dashboard responses.

## Dashboard
Support useful date ranges such as today, last 7 days, last 30 days, this year and custom range, if implemented. Show the active timezone and comparison window. Country charts must be based on available, sufficiently reliable geolocation data; show unknown when unavailable rather than guessing.

## Performance
Aggregate data at query time for small datasets and consider scheduled rollups for larger datasets. Index timestamp and dimensions used by filters. Bound date ranges and result sizes. Cache only with clear invalidation rules.

## Visualization
Use Chart.js when already part of the stack. Provide accessible labels and tabular summaries for charts. Do not rely on color alone. Format numbers and dates consistently.

## Tests
Test timezone boundaries, daylight-saving behavior where relevant, empty ranges, bot filtering, duplicate event handling, country unknowns, permission checks and aggregation correctness.
