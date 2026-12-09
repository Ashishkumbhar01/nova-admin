---
name: nova-admin-ui
description: Designs Nova Admin's responsive administration interface with Bootstrap 5.3, accessible components, jQuery/Ajax interactions, navigation, forms, tables and dashboard widgets.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Admin UI/UX

## Visual direction
Create a clean, modern, professional admin interface. Avoid excessive gradients, visual noise, oversized cards and decorative animation. Use consistent spacing, typography, color tokens, borders, shadows and icon sizing.

## Baseline stack
Use Bootstrap 5.3 and Bootstrap Icons where already selected by the project. Use jQuery for Ajax-driven interactions when required by the project. Do not introduce a second CSS framework or duplicate icon system without approval.

## Responsive shell
Build a reusable admin shell:
- Sidebar navigation with active states and mobile collapse.
- Top bar with page title, breadcrumbs, notifications and profile menu.
- Main content region with consistent max-width and spacing.
- Responsive tables that remain usable on small screens.
- Forms with labels, help text, validation messages and accessible focus states.
- Empty, loading, error and success states for every data-driven component.

## Dashboard
Use summary cards for meaningful metrics, charts for trends, and compact lists for recent activity. Dashboard data must come from real application queries, not hardcoded demo values. Include date-range controls and clearly label units, timezones and comparison periods. Country breakdowns should use aggregated data and respect privacy requirements.

## Interaction
- Use progressive enhancement: core actions should remain understandable without elaborate client-side code.
- For Ajax, centralize request handling, CSRF header/token behavior, response parsing, loading state and error display.
- Prevent duplicate submissions.
- Do not inject untrusted server strings with `.html()`; use safe text insertion or sanitized HTML.
- Use event delegation for dynamically replaced fragments.
- Keep URLs, browser history and server state coherent.
- Respect reduced-motion preferences.

## Accessibility
Use semantic HTML, correct labels, keyboard navigation, visible focus, sufficient contrast, ARIA only when needed, and accessible modal behavior. Do not communicate status by color alone.

## Components
Prefer reusable partials/components for buttons, alerts, cards, tables, pagination, badges, modals, form fields, breadcrumbs and page headers. Avoid one-off styling that drifts from the design system.
