# Localization

Loaded from `SKILL.md` for any user-facing text.

- Always use the standard Framework Medusa localization mechanism. Russian is the default language.
- Add other languages only when explicitly required by the task.
- Do not hardcode user-facing texts bypassing localization.
- For new project functionality with user-facing texts, immediately add `www/app/lang/ru/*.php` and
  register them through the confirmed localization API.
- For Twig, Vue, and React interfaces, build user-facing labels and messages through standard
  localization on the backend and pass them through the documented frontend/backend contract.
- Do not introduce a separate hardcoded frontend dictionary outside registered localization files.
- Split localization files by semantic zones/entities, mirroring the UI/backend structure. Do not put
  unrelated feature texts into a single common dictionary unless the texts are truly shared.
