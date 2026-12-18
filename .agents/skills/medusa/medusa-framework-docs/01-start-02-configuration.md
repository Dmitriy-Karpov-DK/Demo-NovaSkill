# Configuration

Framework Medusa configuration is stored in the `www/config/` directory. This is where application, database connection, mail, queue, storage, autoloader, and frontend build parameters are set.

## app.php

The `www/config/app.php` file stores general application parameters and contains a namespace map for the `medusa/Start/Loader.php` autoloader. For example, it can set the base site address through the `APP_URL` key, the application time zone setup flag through `APP_SET_UTC_TIME_ZONE`, and class autoloading:

```php
$_ENV['APP_URL'] = 'http://localhost:8001';
$_ENV['APP_SET_UTC_TIME_ZONE'] = true;

$_ENV['LOADER_ASSOC_NAMESPACE_DIRECTORY'] = [
    'Medusa' => 'medusa',
    'App' => 'app',
];
```

In this example, the base application address is set, PHP time zone setup to `UTC` is enabled, and a namespace map is configured: core classes from the `Medusa` namespace will be searched in `www/medusa/`, and user classes from the `App` namespace will be searched in `www/app/`.

> [!TIP]
> **Hint**
>
> The `App` → `app` binding is shown here only as an example. For user code, another namespace and another directory can be configured through `LOADER_ASSOC_NAMESPACE_DIRECTORY`.

- `APP_URL` — base application address, for example `http://localhost:8001`;
- `APP_SET_UTC_TIME_ZONE` — whether to enable PHP time zone setup to `UTC`;
- `LOADER_ASSOC_NAMESPACE_DIRECTORY` — map of namespaces and directories for the autoloader.

> [!WARNING]
> **Important**
>
> The `LOADER_ASSOC_NAMESPACE_DIRECTORY` parameter must remain an array in the PHP config. This parameter is used by the autoloader as a namespace map and is not intended to be directly overridden with a string from `.env`.

## database.php

The `www/config/database.php` file contains database connection parameters:

- `BOOTSTRAP_PDO_AUTOCONNECT` — whether to enable database autoconnection in bootstrap;
- `PDO_TYPE` — database driver, for example `mysql`;
- `PDO_HOST` — database host, for example `localhost`;
- `PDO_PORT` — database port, for example `3306`;
- `PDO_NAME` — database name, for example `app`;
- `PDO_CHARSET` — connection charset, for example `utf8`;
- `PDO_USER` — username, for example `medusa`;
- `PDO_PASSWORD` — user password;
- `PDO_OPTIONS` — additional PDO settings:

  - `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` — throw exceptions on errors;
  - `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` — return records as associative arrays;
  - `PDO::ATTR_EMULATE_PREPARES => true` — enable prepared statement emulation.
- `DB_WAIT_TIMEOUT` — idle connection wait timeout in seconds.
- `DB_SET_UTC_TIME_ZONE` — whether to enable database session time zone setup to `UTC`.

> [!WARNING]
> **Important**
>
> The `PDO_OPTIONS` parameter must remain an array in the PHP config. For connection, it is passed to the PDO constructor as an options array and is not intended to be directly overridden with a string from `.env`.

For a separate CLI script or worker, the final database autoconnection flag can be overridden with the special PHP constant `BOOTSTRAP_OVERRIDE_PDO_AUTOCONNECT` before including `www/medusa/index.php`. If this constant is defined, it has priority over the `BOOTSTRAP_PDO_AUTOCONNECT` configuration parameter.

## mail.php

The `www/config/mail.php` file sets outgoing mail parameters:

- `FROM_MAIL` — sender address;
- `REPLY_TO_MAIL` — reply-to address;
- `FAKE_EMAIL_DOMAIN_LIST` — additional fake domains for email address checks.

> [!WARNING]
> **Important**
>
> The `Medusa\Mail\Mail` class uses the `FROM_MAIL` and `REPLY_TO_MAIL` parameters to form the `From` and `Reply-To` headers.
>
> The `Medusa\Helpers\Email` class uses the `FAKE_EMAIL_DOMAIN_LIST` parameter as an additional list of fake domains.

## storage.php

The `www/config/storage.php` file controls local file storage and the Redis server:

- `STORAGE_ROOT_PATH` — base path, for example `/storage`;
- `STORAGE_DIR_PERMISSIONS` — permissions for new directories, for example `0755`;
- `STORAGE_FILE_PERMISSIONS` — permissions for new files, for example `0644`;
- `BOOTSTRAP_REDIS_AUTOCONNECT` — whether to enable Redis server autoconnection in bootstrap;
- `REDIS_SCHEME` — Redis server connection scheme, for example `tcp`;
- `REDIS_HOST` — Redis server host, for example `127.0.0.1`;
- `REDIS_PORT` — Redis server port, for example `6379`;
- `REDIS_USER` — Redis server username, for example `default`;
- `REDIS_PASS` — Redis server user password, for example `default`;
- `REDIS_PREFIX` — prefix automatically added to Redis keys.

For a separate CLI script or worker, the final Redis server autoconnection flag can be overridden with the special PHP constant `BOOTSTRAP_OVERRIDE_REDIS_AUTOCONNECT` before including `www/medusa/index.php`. If this constant is defined, it has priority over the `BOOTSTRAP_REDIS_AUTOCONNECT` configuration parameter.

## queue.php

The `www/config/queue.php` file sets RabbitMQ server connection parameters:

- `BOOTSTRAP_RMQ_AUTOCONNECT` — whether to enable RabbitMQ server autoconnection in bootstrap;
- `RMQ_HOST` — RabbitMQ server host, for example `127.0.0.1`;
- `RMQ_PORT` — RabbitMQ server port, for example `5672`;
- `RMQ_USER` — RabbitMQ server username, for example `guest`;
- `RMQ_PASS` — RabbitMQ server user password, for example `guest`;
- `RMQ_VHOST` — RabbitMQ server virtual host, for example `/`.

For a separate CLI script or worker, the final RabbitMQ server autoconnection flag can be overridden with the special PHP constant `BOOTSTRAP_OVERRIDE_RMQ_AUTOCONNECT` before including `www/medusa/index.php`. If this constant is defined, it has priority over the `BOOTSTRAP_RMQ_AUTOCONNECT` configuration parameter.

## Frontend and Vite

Frontend-layer parameters are set in the `www/config/frontend.json` file. This file is used by `www/vite.config.js` and by bootstrap initialization of `Medusa\Frontend\*` classes.

```json
{
  "src": [
    {
      "path": "/frontend",
      "twig": {
        "entries": [
          "index.html.twig",
          "index.html",
          "template.html.twig",
          "template.html",
          "view.html.twig",
          "view.html"
        ]
      },
      "vite": {
        "entries": [
          "entry.js",
          "entry.jsx",
          "entry.ts",
          "entry.tsx"
        ]
      }
    }
  ],
  "out": {
    "path": "/build"
  },
  "vite": {
    "alias": {
      "@shared": "/frontend/_shared"
    }
  }
}
```

- `src[].path` — list of frontend source directories relative to `www/`. HTTP bootstrap registers these directories as source paths for `TwigView` and `ViteEntry`;
- `src[].twig.entries` — list of Twig filenames to search for inside a block. Values are specified in priority order;
- `src[].vite.entries` — list of entry filenames to search for inside a block. Values are specified in priority order;
- `out.path` — build result directory relative to `www/`. It is used as the base path for Vite and `ViteEntry`;
- `vite.alias` — map of Vite aliases and paths relative to `www/`.

## .env file

A Docker project uses the `.env.example` template. Usually it is copied to the root `.env` file, after which values from configuration files can be overridden:

```ini
ENV_FILE = ./.env

APP_URL = http://localhost:8001
APP_SET_UTC_TIME_ZONE = true

BOOTSTRAP_PDO_AUTOCONNECT = true
PDO_TYPE = mysql
PDO_PORT = 3306
PDO_NAME = app
PDO_CHARSET = utf8mb4
PDO_USER = medusa
PDO_PASSWORD = medusa

DB_WAIT_TIMEOUT = 300
DB_SET_UTC_TIME_ZONE = true

FROM_MAIL = app@mail.ru
REPLY_TO_MAIL = noreply@mail.ru

STORAGE_ROOT_PATH = /storage
STORAGE_DIR_PERMISSIONS = 0755
STORAGE_FILE_PERMISSIONS = 0644

BOOTSTRAP_REDIS_AUTOCONNECT = true
REDIS_SCHEME = tcp
REDIS_PORT = 6379
REDIS_USER = default
REDIS_PASS =
REDIS_PREFIX =

BOOTSTRAP_RMQ_AUTOCONNECT = true
RMQ_PORT = 5672
RMQ_USER = guest
RMQ_PASS = guest
```

> [!WARNING]
> **Important**
>
> Do not remove the `ENV_FILE` parameter from the root `.env` file. Docker Compose uses it to mount exactly this file into `www/.env`. If the root `.env` is missing, `.env.example` will be used for mounting by default.
>
> If the root `.env` is missing, the database container will take the `PDO_NAME`, `PDO_USER`, and `PDO_PASSWORD` values from `docker-compose.yml` settings.

> [!TIP]
> **For reference**
>
> The `.env` example does not list all possible parameters. If a variable is missing from `.env`, the value set in the corresponding PHP config from `www/config/` remains in effect.

> [!TIP]
> **Tips**
>
> To get the value of any parameter in code, use the `env('KEY')` function. For example: `env('APP_URL')`.
>
> You can add your own parameters to configuration files and `.env` if your application needs them.
>
> It is convenient to override scalar values through `.env`. Leave parameters defined as arrays in PHP configs, for example `LOADER_ASSOC_NAMESPACE_DIRECTORY` and `PDO_OPTIONS`, in `www/config/*.php` files.
>
> In the standard Docker environment, the application connects to the database by default using a regular `medusa` user. For a real project, set custom `PDO_USER` and `PDO_PASSWORD` values before the first start of the database container.
