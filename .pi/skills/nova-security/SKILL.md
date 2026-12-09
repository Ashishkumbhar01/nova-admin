---
name: nova-security
description: Reviews and implements Nova Admin security: authentication, authorization, sessions, CSRF, XSS, SQL injection prevention, uploads, rate limiting and secure configuration.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Security Engineering

Treat every request, stored content field, uploaded file and external response as untrusted.

## Identity and access
- Use password hashing APIs (`password_hash`, `password_verify`, `password_needs_rehash`).
- Enforce authorization server-side for every route and object operation.
- Use roles and granular permissions; deny by default.
- Prevent insecure direct object references by checking ownership/scope on every access.
- Rate-limit login, password reset, OTP and other abuse-prone endpoints.
- Avoid account enumeration in authentication and recovery responses.

## Sessions and cookies
- Enable strict session mode and cookie-only sessions.
- Regenerate session IDs after authentication and privilege changes.
- Set Secure in HTTPS production, HttpOnly and an appropriate SameSite policy.
- Set sensible idle and absolute session expiration.
- Invalidate sessions on logout, password reset and relevant security events.
- Never store passwords or secrets in session data.

## Request protections
- Use CSRF tokens on state-changing requests, including Ajax.
- Validate HTTP method and content type.
- Apply output encoding by context; sanitize intentionally permitted HTML with an allow-list sanitizer.
- Use prepared SQL statements.
- Validate redirects against an allow-list or same-origin policy.
- Add security headers appropriate to the deployment, including CSP where feasible, frame restrictions, nosniff and referrer policy.
- Avoid leaking exception details, secrets, tokens or SQL to clients/logs.

## Uploads
Follow the nova-media skill. Never execute uploaded files. Keep private files behind authorized download handlers.

## Secrets and configuration
Load secrets from environment or deployment secret storage. Commit only safe example placeholders. Do not log credentials, session IDs, reset tokens or sensitive user data.

## Security review checklist
Check authentication, authorization, CSRF, XSS, SQL injection, SSRF where URLs are fetched, path traversal, file upload validation, mass assignment, rate limiting, session fixation, open redirects, insecure defaults and dependency vulnerabilities.

## Testing
Add negative tests for unauthorized access, cross-user object access, invalid CSRF, malicious HTML, SQL payloads, forged upload MIME, path traversal, brute-force throttling and expired sessions. Do not claim a security audit is complete based only on static inspection.
