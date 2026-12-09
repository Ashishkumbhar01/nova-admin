---
name: nova-seo
description: Implements Nova CMS SEO metadata, canonical URLs, robots directives, Open Graph and Twitter/X cards, social thumbnail previews and safe metadata rendering.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova SEO Manager

## Metadata fields
For each supported content type, define validated fields for:
- SEO title.
- Meta description.
- Canonical URL.
- Robots directives (allow-listed values).
- Open Graph title, description, image and URL/type where needed.
- Twitter/X card type, title, description and image.
- Optional structured data only for explicitly supported schema types.

Define sensible fallbacks from content title, excerpt and featured image without overwriting explicitly authored metadata.

## Validation
- Enforce documented length guidance in the UI, but do not treat character counts as a ranking guarantee.
- Validate URLs and allow only safe schemes such as HTTPS/HTTP where appropriate.
- Prevent open redirects and unsafe image URLs.
- Normalize canonical URLs against the configured site URL.
- Escape all metadata attribute values.
- Do not emit duplicate title, description, canonical or social tags.

## Preview
Build a preview that approximates search/social snippets and clearly states that actual rendering varies by platform. Use the saved thumbnail or selected media item. Show missing-field warnings and fallback values.

## Rendering
Centralize metadata generation in a view/service layer. Public pages should render correct title, description, canonical, robots, Open Graph and Twitter/X tags. Do not render admin-only metadata on unrelated pages.

## Tests
Cover missing values, fallback precedence, quotes and HTML injection in metadata, invalid URL schemes, canonical normalization, duplicate tags and image removal.
