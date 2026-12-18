# TwigView

`Medusa\Frontend\TwigView` is responsible for server-side rendering of Twig templates.

## Class Initialization

Within an HTTP request, the class is initialized automatically when the application is loaded: `Medusa\Frontend\TwigView::addSrcPath(Medusa\Frontend\Path $srcPath)` and `Medusa\Frontend\TwigView::setEntries(array $entries)`. The methods receive a source path from `src[].path` and the Twig filename list from `src[].twig.entries` in `www/config/frontend.json`.

## Choosing a Frontend Entity

To work with Twig, use the factory method `Medusa\Frontend\TwigView::from($entity)`, where `$entity` is the directory name inside one of the registered frontend source paths:

```php
use Medusa\Frontend;

$twigView = Frontend\TwigView::from('themes');
```

> [!WARNING]
> **Important**
>
> The directory passed in `$entity` must exist in at least one registered frontend source directory, for example inside `www/frontend/` or another path from `src[].path`.

> [!TIP]
> **For Reference**
>
> With the standard `src[].path`, the `themes` value will correspond to the `www/frontend/themes/` directory.

## Template Rendering

Rendering is performed by the `$twigView->render($name, $data = [])` method, where `$name` is the directory name inside a registered frontend source directory, for example inside `www/frontend/{entity}/`, and `$data` is the Twig context:

```php
$result = $twigView->render('default', [
    'lang' => 'en',
    'title' => 'Greeting',
    'content' => "<h1>Welcome!</h1>\n\t<p>This is the greeting page!</p>",
]);

$html = $result->html;
```

The `render()` method returns an object with the `html` field. This field contains the ready HTML string of the rendered Twig template.

> [!WARNING]
> **Important**
>
> The directory passed in `$name` must exist in at least one registered frontend source directory, for example inside `www/frontend/{entity}/` or another path from `src[].path`.

> [!TIP]
> **For Reference**
>
> The Twig file search order inside `www/frontend/{entity}/{name}/` is defined by `src[].twig.entries`. Values are specified in priority order. In the standard configuration, the list contains `index.html.twig`, `index.html`, `template.html.twig`, `template.html`, `view.html.twig`, and `view.html`.
>
> From the example, the `default` value for `$name` corresponds to the `www/frontend/themes/default/` path.
>
> Rendering uses cached compiled Twig templates in the `www/cache/` directory.

Example contents of the `www/frontend/themes/default/index.html.twig` file:

```html
<!doctype html>
<html lang="{{ lang | default('en') }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ title | default('Page') }}</title>
</head>
<body>
  {{ content | raw }}
</body>
</html>
```

## Twig Filenames

The Twig filename list is set in `src[].twig.entries` of `www/config/frontend.json`. Values are specified in priority order. Names must match files inside the rendered block.

The list is registered with `Medusa\Frontend\TwigView::setEntries(array $entries)`.
