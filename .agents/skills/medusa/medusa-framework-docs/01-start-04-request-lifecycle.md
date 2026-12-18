# Request lifecycle

The entry point for all HTTP requests is the `www/medusa/index.php` file. The web server redirects every request to it if the request does not match an existing file, directory, or symlink.

> [!WARNING]
> **Important**
>
> When launched from CLI, the HTTP layer is not initialized: `Medusa\Http\Server`, `Medusa\Http\Request`, `Medusa\Frontend\*`, `Medusa\Http\Route`, and route files are not connected.

## Request processing order

1. Global constants from `www/medusa/constants.php` are included.
2. Base and helper functions from `www/medusa/functions.php` are included.
3. The Composer autoloader `www/vendor/autoload.php` is loaded.
4. Configuration files are loaded: `www/config/app.php`, `www/config/database.php`, `www/config/mail.php`, `www/config/storage.php`, and `www/config/queue.php`.
5. `Dotenv` is initialized and the mounted `www/.env` is included.
6. The main class autoloader `Medusa\Start\Loader` is registered.
7. Modules are initialized and their early bootstrap files are included: `www/modules/<module_name>/constants.php`, `www/modules/<module_name>/functions.php`, and `www/modules/<module_name>/config/module.php`.
8. If the `APP_SET_UTC_TIME_ZONE` parameter is enabled, PHP time zone is set to `UTC`.
9. The final database autoconnection flag is calculated. The `BOOTSTRAP_PDO_AUTOCONNECT` parameter is used by default, and if the special PHP constant `BOOTSTRAP_OVERRIDE_PDO_AUTOCONNECT` is defined in advance, its value has priority. If the final flag is enabled, a database connection is created through `Medusa\DataBase\PDO`.
10. If the database connection is created, `DB_WAIT_TIMEOUT` is set for it (idle connection wait timeout).
11. If the database connection is created and the `DB_SET_UTC_TIME_ZONE` parameter is enabled, the database time zone is set to `UTC`.
12. The final Redis server autoconnection flag is calculated. The `BOOTSTRAP_REDIS_AUTOCONNECT` parameter is used by default, and if the special PHP constant `BOOTSTRAP_OVERRIDE_REDIS_AUTOCONNECT` is defined in advance, its value has priority. If the final flag is enabled, a Redis server connection is created through `Medusa\Storage\Redis`, and the `REDIS_PREFIX` parameter is passed to the client as the key prefix.
13. The final RabbitMQ server autoconnection flag is calculated. The `BOOTSTRAP_RMQ_AUTOCONNECT` parameter is used by default, and if the special PHP constant `BOOTSTRAP_OVERRIDE_RMQ_AUTOCONNECT` is defined in advance, its value has priority. If the final flag is enabled, a RabbitMQ server connection is created through `Medusa\Queue\RabbitMQ`.
14. The user bootstrap file `www/init.php` is included.
15. Module user bootstrap files `www/modules/<module_name>/init.php` are included.
16. `Medusa\Lang\Loc` is initialized to include localization files.
17. For HTTP requests, `Medusa\Http\Route` is initialized based on `Medusa\Http\Server` and `Medusa\Http\Request`.
18. For HTTP requests, the frontend layer is initialized: `www/config/frontend.json` and `www/modules/<module_name>/config/frontend.json` files are read; for every path from `src[].path`, `Medusa\Frontend\TwigView::addSrcPath(Path $srcPath)` and `Medusa\Frontend\ViteEntry::addSrcPath(Path $srcPath)` are called; the `src[].twig.entries` and `src[].vite.entries` lists are passed to `Medusa\Frontend\TwigView::setEntries(array $entries)` and `Medusa\Frontend\ViteEntry::setEntries(array $entries)`; and the `out.path` path is passed to `Medusa\Frontend\ViteEntry::setOutPath(Path $outPath)`.
19. Module routes (`www/modules/<module_name>/routes/api.php` and `www/modules/<module_name>/routes/web.php`) are included, then the `www/medusa/routes.php` file is included; it then includes `www/routes/api.php` and `www/routes/web.php`.
20. After route registration, the framework determines whether the current path belongs to the Web or API layer and, if necessary, finishes the request with the built-in `404` or `405` response.
21. Any uncaught exception during bootstrap, request initialization, route registration, or handler execution is logged through `write_log_throwable()`.
22. After logging, the uncaught error is converted into a centralized response: by default, the code and text of the original exception are used. If the code is outside the `400` to `599` range, the fallback `500 Internal Server Error` is returned. If the error text is empty, it is replaced with `Unknown Error`. Response format: an HTML page for a Web route or a JSON response for an API route.
