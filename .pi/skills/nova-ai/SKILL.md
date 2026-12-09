---
name: nova-ai
description: Adds optional AI features to Nova Admin through provider-agnostic adapters, explicit configuration, permission checks, privacy controls and graceful fallback.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Optional AI Integration

AI is an optional extension. Nova Admin's CMS, editor, media manager, SEO tools and dashboard must remain fully usable when AI is disabled or no provider credentials are configured.

## Architecture
- Define a provider-neutral interface for text generation or other explicitly approved capabilities.
- Keep provider SDKs behind adapters.
- Load API keys from environment/secret storage; never expose them to browser code.
- Add timeouts, bounded retries, rate limits, usage limits and cost visibility.
- Make provider selection and feature enablement explicit in configuration.
- Keep prompts and provider response parsing separate from controllers.

## UX and permissions
- Clearly label AI-generated suggestions.
- Require a human to review and approve generated content before publishing.
- Do not silently rewrite or publish user content.
- Enforce permissions before sending content to an external provider.
- Disclose what content is transmitted and allow administrators to disable the integration.
- Avoid sending credentials, private user data or unrelated database records.

## Failure handling
Handle disabled configuration, missing credentials, provider errors, timeouts, malformed output and quota exhaustion. Preserve the user's original content and provide a non-AI workflow.

## Tests
Use fake providers. Test disabled mode, missing credentials, provider timeout, malformed output, permission denial, rate limits and confirmation before publishing.
