# Docker-first execution

Loaded from `SKILL.md` before running any PHP, Composer, Node, npm, lint, install, build, or HTTP
check.

## 1. Runtime

- The real application runtime environment is the `web` container.
- The project runs in Docker. The main application container is `web` with PHP 8.4, Node.js 24,
  Vue 3, and React 19.
- The `web` service from `docker-compose.yml` mounts the local `./www` folder to `/var/www/html`.
- The application working directory inside the container is `/var/www/html`.
- Run PHP, Composer, Node, npm, lint, install, build, and HTTP checks through
  `docker compose exec -T web ...` or, if the service is not running, through the project service
  `docker compose run --rm web ...`.
- Run Composer/npm commands from `/var/www/html` inside the `web` container. Before install/build,
  check the working directory if there is a risk of running a command from the repository root.

## 2. Forbidden substitutes

- Do not use host PHP/Composer/Node/npm as a source of truth when project compatibility matters.
- Do not replace `web` with one-off generic images such as `php:*`, `node:*`, or `alpine:*` for
  compatibility checks: they do not have the project runtime, extensions, env, and mounted layout of
  the `web` service.

## 3. Bind-mount gate

Docker-first does not cancel repository-level restrictions, including `.aiignore`.

Before `docker compose run/up`, `exec`, and HTTP smoke checks, compare bind mounts in
`docker-compose.yml` with `.aiignore`. If the run or the command itself may create or change
restricted host bind mounts, do not run it without explicit permission and use a static check.

## 4. Fallback

If neither `docker compose exec -T web ...` nor `docker compose run --rm web ...` can be used without
violating this file and `.aiignore`, do not fall back to host or generic runtime. Perform only a
textual static check and explicitly state the limitation.
