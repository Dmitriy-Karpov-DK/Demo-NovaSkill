# Twig

`Medusa\Helpers\Frontend\Twig` is responsible for server-side rendering of Twig templates through the helper class fluent API.

## Selecting a frontend entity

To work with Twig, use the constructor `new Medusa\Helpers\Frontend\Twig($entity)`, where `$entity` is the name of a directory inside one of the registered frontend source directories:

```php
use Medusa\Helpers\Frontend;

$twig = new Frontend\Twig('themes');
```

> [!WARNING]
> **Important**
>
> The directory passed in `$entity` must exist in at least one registered frontend source directory, for example inside `www/frontend/` or another path from `src[].path`.

> [!TIP]
> **For reference**
>
> With the standard `src[].path`, the `themes` value corresponds to the `www/frontend/themes/` directory.

## Twig Filenames

The Twig file search order inside `www/frontend/{entity}/{name}/` is defined by `src[].twig.entries`. Values are specified in priority order. In the standard configuration, the list contains `index.html.twig`, `index.html`, `template.html.twig`, `template.html`, `view.html.twig`, and `view.html`.

The Twig filename list is set in `src[].twig.entries` of `www/config/frontend.json`. Values are specified in priority order. Names must match files inside the rendered block.

## Registering a Twig template

Template registration is performed with `$twig->include($name, $data = [])`, where `$name` is the name of a directory inside a registered frontend source directory, for example inside `www/frontend/{entity}/`, and `$data` is the Twig context:

```php
$twig->include('default', [
    'html' => [
        'lang' => 'en',
    ],
    'head' => [
        'title' => 'Greeting',
    ],
]);
```

The `include()` method returns the current object, so it can be called in a chain multiple times.

> [!WARNING]
> **Important**
>
> The directory passed in `$name` must exist in at least one registered frontend source directory, for example inside `www/frontend/{entity}/` or another path from `src[].path`.

## Including Vite fragments

Vite fragments are included with `$twig->with(Medusa\Helpers\Frontend\Vite $object)`:

```php
$vite = new Medusa\Helpers\Frontend\Vite('themes');

$twig->with(
    $vite->include('default', [
        'title' => 'Welcome!',
        'subTitle' => 'This is the greeting page!',
    ])
);
```

The `with()` method returns the current object, so it can be called in a chain multiple times.

`Medusa\Helpers\Frontend\Vite` is described in more detail in the **Helpers -> Vite** section.

> [!TIP]
> **For reference**
>
> The `with()` method moves sections from Vite into the Twig context according to the following mapping:
>
> - section `preload` -> context `head.preload`;
> - section `css` -> context `head.styles`;
> - section `html` -> context `body.content`;
> - section `js` -> context `body.scripts`;
> - section `json` -> context `body.state`.

## Automatically Including Vite Fragments

Shared Vite fragments are included with the static `Medusa\Helpers\Frontend\Twig::autoWith(Medusa\Helpers\Frontend\Vite $object)` method:

```php
use Medusa\Helpers\Frontend;

Frontend\Twig::autoWith(
    Frontend::vite('constructor')->include('sphere')
);
```

The method adds the Vite object to a shared list that is applied to Twig renders before the result is formed.

## Getting the HTML result

The result is obtained with `$twig->html($toString = false)`:

```php
$html = $twig->html(true);
```

By default, the `html()` method returns an array of HTML fragments. If the `$toString` argument is passed with the value `true`, the method will return a ready HTML string.

> [!TIP]
> **For reference**
>
> The method returns the contents of the Twig file found by the order from `src[].twig.entries`.
>
> From the example, the `default` value for `$name` corresponds to the path `www/frontend/themes/default/`.

Example contents of `www/frontend/themes/default/index.html.twig`:

```html
<!doctype html>
<html lang="{{ html.lang | default('en') }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ head.title | default('Page') }}</title>

  {{ head.preload | join('\n\t') | raw }}

  {{ head.styles | join('\n\t') | raw }}
</head>
<body>
  {{ body.content | join('\n\t') | raw }}

  {{ body.scripts | join('\n\t') | raw }}

  {{ body.state | join('\n\t') | raw }}
</body>
</html>
```
