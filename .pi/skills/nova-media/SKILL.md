---
name: nova-media
description: Implements Nova Admin's media and file manager, including secure uploads, image metadata, thumbnails, storage abstraction, browsing and deletion.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Media and File Manager

## Storage design
Keep media storage behind a service interface so local disk storage can be replaced or extended. Separate public assets from private files. Store metadata in the database and file bytes in configured storage.

## Upload security
- Enforce server-side size limits and per-user quotas where required.
- Validate extension, MIME type using server-side inspection, and file signature where applicable.
- Generate random storage names; never trust the client filename as a path.
- Allow-list file types. Images should be limited to explicitly supported formats such as JPEG, PNG, WebP and GIF if the project enables them.
- Reject executable and active content formats unless a narrowly defined safe use case exists.
- Prevent path traversal, overwrite attacks and double-extension bypasses.
- Store uploads outside executable web roots where possible. If public storage is used, configure the server to disable script execution and content sniffing.
- Re-encode raster images when appropriate and strip sensitive metadata when required.
- Never trust browser-provided MIME type.

## Media metadata
Track original display name, generated storage key, MIME type, byte size, dimensions for images, uploader, timestamps, alt text, caption and storage visibility. Do not expose absolute server paths.

## UX
Provide grid/list views, search, filters, pagination, upload progress, image preview, alt-text editing, copy URL, safe replacement and confirmation before deletion. Use generated thumbnails rather than loading original large images in every grid cell.

## Deletion and references
Check whether media is referenced by content before deletion. Define detach, replace, soft-delete or block behavior. Delete database metadata and bytes consistently, with failure recovery for partial operations.

## Tests
Test spoofed MIME types, oversized uploads, traversal filenames, duplicate names, unsupported formats, authorization, private-file access, thumbnail generation and deletion of referenced media.
