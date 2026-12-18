# Architecture

Framework Medusa uses a compact structure: the main code is located in the `www/` directory, while additional settings and data are moved to the project root. Key files and directories are listed below.

## www/ directory

| Object | Purpose |
| --- | --- |
| `.htaccess` | Apache rules: default UTF-8 charset; directory listing disabled; symlinks allowed; index file set to `medusa/index.php`; PHP error output disabled; PHP error logging enabled to `logs/php_errors.log`; all requests that do not match a real file, directory, or symlink are redirected to `medusa/index.php`. |
| `.env` | Environment-variable file mounted from the root. In Docker, the source is the root `.env`, or `.env.example` if it is missing. The file contains parameters such as `APP_URL`, `PDO_USER`, `PDO_PASSWORD`, `FROM_MAIL`, etc. |
| `init.php` | User bootstrap file. |
| `error.php` | HTML page for application Web errors. |
| `favicon.ico` | Application icon. |
| `robots.txt` | Indexing settings for search robots. |
| `sitemap.xml` | Sitemap. |
| `composer.json` | Project root Composer file. |
| `composer.lock` | Locked versions of installed Composer packages. |
| `vendor/` | Installed Composer packages. |
| `package.json` | Project root npm file. |
| `package-lock.json` | Locked versions of installed npm packages. |
| `node_modules/` | Installed npm packages. |
| `vite.config.js` | Vite build configuration for the frontend layer with React and Vue plugins. |
| `frontend/` | Frontend-layer sources: Twig templates, Vue/React components, and shared utilities. |
| `build/` | Vite build result (CSS/JS/images, fonts, and `.vite/manifest.json`). |
| `medusa/` | Main framework core code. **Important:** user files are not created in this directory. |
| `modules/` | Connected application modules. |
| `config/` | Configuration files. |
| `routes/` | Web and API routes. |
| `cache/` | Cache directory: mounted from `.volumes/cache/`. |
| `storage/` | Local application file storage: mounted from `.volumes/storage/`; when the `STORAGE_ROOT_PATH` parameter changes, the mount path changes with it. |
| `logs/` | Application logs: mounted from `.volumes/logs/`. |

## www/medusa/ directory

| Object | Purpose |
| --- | --- |
| **Start/** |  |
| `Loader.php` | Class autoloader registration. |
| **Base/** |  |
| `Abstracts/Response.php` | Base abstract class for HTTP response types. |
| `Interfaces/Resource.php` | Interface for controllers with CRUD methods. |
| `Interfaces/ServerUrl.php` | Contract for working with the server URL. |
| `Traits/SecurePassword.php` | Internal trait for hashing and checking passwords. |
| **Http/** |  |
| `Server.php` | Working with the current request address. |
| `Request.php` | Working with the incoming HTTP request. |
| `Response.php` | Forming an HTTP response. |
| `Response/Html.php` `Response/JsonResult.php` `Response/JsonError.php` | Response types for HTML and JSON responses. |
| `Route.php` | Working with Web routes. |
| `Api.php` | Working with API routes. |
| `Client/Curl.php` | HTTP client based on cURL. |
| `Cookie.php` | Working with cookies. |
| `Session.php` | Working with sessions. |
| **Helpers/** |  |
| `Code.php` | Numeric code generator by mask. |
| `Hash.php` | String hash generator. |
| `Uuid.php` | UUID version 4 generator. |
| `Token.php` | Token generator. |
| `Email.php` | Checking email addresses, fake domains, and reading the address value. |
| `Phone.php` | Preparing phone numbers for storage and output. |
| `Frontend.php` | Helper-layer facade for fluent work with Twig and Vite approaches. |
| `Frontend/Twig.php` | Helper wrapper over TwigView. |
| `Frontend/Vite.php` | Helper wrapper over ViteEntry. |
| **DataBase/** |  |
| `PDO.php` | Extension of standard PDO with additional capabilities. |
| **Lang/** |  |
| `Loc.php` | Loading and getting localized messages. |
| **Mail/** |  |
| `Mail.php` | Forming and sending emails. |
| **Queue/** |  |
| `RabbitMQ.php` | Working with RabbitMQ queues. |
| **Storage/** |  |
| `Directory.php` | Working with directories. |
| `File.php` | Working with files. |
| `Image.php` | Working with images. |
| `Redis.php` | Working with Redis data. |
| **Frontend/** |  |
| `Path.php` | Forming full and relative paths to frontend sources and the build directory. |
| `ManifestJson.php` | Forming the path to `.vite/manifest.json` in the build directory. |
| `TwigView.php` | Rendering Twig templates from one or more frontend source directories with caching in `www/cache/`. |
| `ViteEntry.php` | Generating preload/CSS/JS tags from the manifest and outputting mount/state for Vite entry applications from one or more frontend source directories. |
| **Module/** |  |
| `Module.php` | Initializing the module list and including module system files. |
| **Other** |  |
| `index.php` | Application entry point and environment initialization. |
| `constants.php` | Global application constants. |
| `functions.php` | Including base and helper functions from `functions/`. |
| `functions/` | Set of base and helper functions. |
| `routes.php` | Declaration of system Web and API routes, as well as inclusion of `www/routes/api.php` and `www/routes/web.php`. |
| `composer.json` | Core Composer file with runtime dependencies. Included by the root `composer.json` through `wikimedia/composer-merge-plugin`. |
| `package.json` | Core npm file with frontend runtime dependencies. Included by the root `package.json` through workspaces. |

## www/config/ directory

| Object | Purpose |
| --- | --- |
| `app.php` | Base application parameters and class autoloading rules. |
| `database.php` | Database connection settings and parameters. |
| `mail.php` | Email sending parameters. |
| `storage.php` | Parameters of local file storage and the Redis server. |
| `queue.php` | RabbitMQ server connection parameters. |
| `frontend.json` | Frontend-layer parameters: source directories, build directory, and Vite aliases. |

## www/routes/ directory

| Object | Purpose |
| --- | --- |
| `api.php` | API route declaration. |
| `web.php` | Web route declaration. |
