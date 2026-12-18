# SEO

Loaded from `SKILL.md` for public pages, indexing, or site structure.

- SEO entry points are the public root routes `/robots.txt` and `/sitemap.xml`. The files
  `www/robots.txt` and `www/sitemap.xml` are static files, not the default mechanism.
- Update SEO only for changes that affect public URLs, indexing, or site structure.
- Every public page must render `<title>`, `<meta name="description">`, and `<link rel="canonical">`
  in the server HTML.
- Build canonical and sitemap URLs from `APP_URL`. Do not hardcode a domain and do not leave the
  placeholder domain that ships with the project template.
- Content that must be indexed belongs to the server HTML, not only to the Vue/React application that
  mounts after it.
- Routes that must stay out of search need an explicit `noindex` directive and must not appear in the
  sitemap.

## 1. Static file versus route

- `www/.htaccess` rewrites to `medusa/index.php` only when the request matches no real file,
  directory, or symlink (`RewriteCond %{REQUEST_FILENAME} !-f`). A static `www/sitemap.xml` or
  `www/robots.txt` therefore wins over a route with the same path and is served by Apache before the
  framework starts.
- Do not keep both. A static SEO file that carries a domain must be deleted in the same change that
  adds its route, otherwise the route is dead code and never runs.
- There is no build-time `APP_URL` substitution: `.docker/entrypoint.sh` runs only `composer install`
  and `npm run build`, and `www/` is bind-mounted as is. A static sitemap cannot track `APP_URL` and
  drifts from the URL set that the data produces.

## 2. sitemap.xml

- Generate `/sitemap.xml` in a controller from the same data that produces public URLs (models/DB in
  a DB-driven project), not as a hand-maintained copy. Every `<loc>` is built from `APP_URL`.
- Register the route in `www/routes/web.php` as a regular non-CRUD route; the handler takes
  `Request $request` first and returns a confirmed concrete response object.
- The framework has no XML response type: the confirmed concrete responses are `Html`, `JsonResult`,
  and `JsonError`. Serve the sitemap through `Medusa\Http\Response\Html($xml, 200, false)`, which
  sends `Content-Type: text/html; charset=UTF-8`. Do not add a custom response class and do not
  change `www/medusa`.
- When a strict `application/xml` Content-Type is required, generate the file from `www/app/cli/...`
  through `.docker/etc/crontab` and keep serving it statically; state that the route variant loses
  the canonical type.

## 3. robots.txt

- A static `robots.txt` is allowed only while it contains no absolute URL. The `Sitemap:` directive
  requires an absolute URL, so a project that uses it serves `robots.txt` from a route.
- Serve `/robots.txt` through `Medusa\Http\Response\Html($text, 200, true)`, which sends
  `Content-Type: text/plain; charset=UTF-8`. Escape mode must stay `true` for this response, so the
  body must not contain `&`.
