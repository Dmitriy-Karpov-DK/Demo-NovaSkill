# Modules

Modules are placed in the `www/modules/` directory. Each direct `<module_name>` subdirectory of this directory is considered a separate module and is connected by the framework during bootstrap.

> [!WARNING]
> **Important**
>
> Modules are connected in alphabetical order by directory name. If order between modules matters, account for it when naming directories.

## Module structure

Module files are described in the table below. Module-map files are listed in the order in which the framework builds them.

> [!WARNING]
> **Important**
>
> Files marked as required in the table must be present in every module. If a module has nothing to connect in some PHP layer yet, leave the corresponding file empty with the opening `<?php` tag. For `config/frontend.json`, use valid JSON.

| Object | Purpose | Required |
| --- | --- | --- |
| `constants.php` | Module constants. | Yes |
| `functions.php` | Module functions. | Yes |
| `config/module.php` | PHP module configuration. | Yes |
| `config/frontend.json` | Additional source directories and Vite aliases for the module frontend layer. | Yes |
| `init.php` | User bootstrap file of the module. | Yes |
| `routes/api.php` | Module API routes. | Yes |
| `routes/web.php` | Module Web routes. | Yes |
| `composer.json` | Module Composer file. | No |
| `package.json` | Module npm file. | No |

## Module dependencies

For PHP module dependencies, add `composer.json`: the root Composer merge-plugin includes
`modules/*/composer.json`. For frontend dependencies, add `package.json`: root npm workspaces include `modules/*`.

### composer.json

```json
{
    "name": "modules/example",
    "type": "library",
    "require": {
    }
}
```

### package.json

```json
{
  "name": "@modules/example",
  "private": true,
  "dependencies": {
  }
}
```

## File examples

The minimal examples below show only files from the module map.

### constants.php

```php
<?php

define('MODULE_EXAMPLE_ROOT_PATH', '/modules/example');
define('MODULE_EXAMPLE_ROOT_FULL_PATH', ROOT_FULL_PATH . MODULE_EXAMPLE_ROOT_PATH);
```

### functions.php

```php
<?php
```

### config/module.php

```php
<?php

$_ENV['LOADER_ASSOC_NAMESPACE_DIRECTORY']['Example'] = MODULE_EXAMPLE_ROOT_PATH . '/classes';
```

### config/frontend.json

The module frontend config adds source directories and Vite aliases for the module.

```json
{
  "src": [
    {
      "path": "/modules/example/frontend",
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
  "vite": {
    "alias": {
      "@shared_module_example": "/modules/example/frontend/_shared"
    }
  }
}
```

> [!TIP]
> **For reference**
>
> Module frontend files follow the common frontend/backend contract: Twig templates and Vite entries are searched inside directories from `src[].path`, and routes or controllers connect them through `Frontend::twig(...)` and `Frontend::vite(...)`.

### init.php

```php
<?php

use Medusa\Lang\Loc;

Loc::addFile(MODULE_EXAMPLE_ROOT_PATH . '/lang/ru/example.php');
```

### routes/api.php

```php
<?php
```

### routes/web.php

```php
<?php

use Medusa\Helpers\Frontend;
use Medusa\Http\Response;
use Medusa\Http\Route;

Route::get('/example', function () {
    return new Response\Html(
        Frontend::twig('example')
            ->include('page', [
                'html' => [
                    'lang' => 'ru',
                ],
                'head' => [
                    'title' => 'Example',
                ],
            ])
            ->with(
                Frontend::vite('example')->include('page', [
                    'title' => 'Welcome',
                ])
            )
            ->html(true),
        200, false
    );
});
```

## Connection order

1. The framework collects the list of directories from `www/modules/`.
2. `constants.php` and `functions.php` are included for each module.
3. `config/module.php` is included for each module.
4. `init.php` is included for each module.
5. For HTTP requests, each module's `config/frontend.json` is read: `src` and `vite.alias` are used.
6. Before root routes, each module's `routes/api.php` and `routes/web.php` are included.
