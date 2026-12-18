# Auth, validation, and uploads

Loaded from `SKILL.md` for authentication, security controls, server-side validation, or file
uploads.

## Contents

1. Auth and security controls
2. Validation
3. Uploads

## 1. Auth and security controls

Applies to authentication, password reset, rate limits, captcha, CSRF, account lockout, and token
expiry.

- If a confirmed Framework Medusa API exists for the exact concern, use it.
- If none exists, implement only endpoint/model-scoped project-local logic in `www/app` using
  confirmed SecurePassword, Session/Cookie, Token, Mail, `$PDO`, `$REDIS`, and response APIs.
- Do not create a framework-like auth/guard/middleware/rate-limit layer in `www/medusa`, a generic
  security service, or a wrapper over Medusa APIs.
- If the task or config does not define limits, TTLs, CSRF mode, captcha trigger, or lockout policy
  for a required concern, record the missing project decision instead of hiding constants in code.

## 2. Validation

- Keep backend validation before DB/storage/mail/queue effects.
- Return confirmed response objects and localize validation messages through registered localization
  files.
- For API field validation errors, use the existing project payload format or one consistent
  serializable `errors` map in the `JsonError` data argument.
- Do not create a custom response class or return raw arrays.
- Do not rely on frontend-only validation for server-side constraints.

## 3. Uploads

- Read uploaded file metadata through `Request::FILE`.
- Validate task-defined MIME/extension/size/ownership before storage, then use confirmed Storage
  File/Image APIs.
- If the task does not define an upload policy, record a minimal project-local policy instead of
  accepting arbitrary upload types.
