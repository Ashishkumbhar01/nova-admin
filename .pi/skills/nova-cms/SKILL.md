---
name: nova-cms
description: Builds Nova Admin's built-in CMS: posts, pages, categories, tags, drafts, publishing, revisions, HTML editor workflows and content lifecycle.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Built-in CMS

## Core content model
Design the CMS around explicit content entities and lifecycle rules. Typical entities include:
- Posts or articles.
- Pages.
- Categories and tags.
- Content-to-taxonomy relations.
- Authors/editors.
- Revisions or version history when required.
- SEO metadata associated with content.
- Media references.

Inspect the current schema before adding or renaming entities.

## Content lifecycle
Support clear states such as draft, published, scheduled and archived if the product requirements call for them. Enforce transitions in application services, not only in UI controls. Store publication timestamps in UTC and display in the configured timezone.

## Editing and rendering
- The page editor supports HTML as a deliberate authoring capability.
- Treat submitted HTML as untrusted. Apply a maintained allow-list sanitizer before rendering; define allowed tags, attributes, URL schemes and embed policy.
- Never assume that a WYSIWYG editor makes content safe.
- Keep raw/source editing and preview behavior explicit.
- Render content through templates with context-appropriate escaping.
- Avoid executing PHP, template directives or arbitrary scripts from stored content.
- Preview must use the same rendering and sanitization policy as public output.

## Taxonomy
- Slugs must be normalized and unique within the chosen scope.
- Prevent accidental deletion of taxonomies that are still assigned; define reassignment or detach behavior.
- Support search, pagination and counts without loading all records.
- Validate relation ownership and permissions on the server.

## Content operations
Implement create, edit, preview, publish, schedule, unpublish, archive and delete as authorized use cases. Use transactions for multi-table changes. Prefer soft deletion only when restore/audit behavior is defined.

## Editorial UX
Provide clear validation feedback, unsaved-change warnings, status labels, publish scheduling, revision comparison/restore if revisions exist, and accessible keyboard-operable controls.

## Acceptance checks
Test HTML sanitization, slug collisions, permission boundaries, lifecycle transitions, scheduled publishing, pagination, taxonomy assignment and SEO metadata persistence.
