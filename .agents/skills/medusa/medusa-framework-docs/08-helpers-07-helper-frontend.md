# Frontend facade

`Medusa\Helpers\Frontend` is a facade for creating the `Twig` and `Vite` frontend helper objects.

## Facade purpose

The class is used as a single entry point to the frontend helper layer. The facade does not render and does not form tags by itself: it creates and returns instances of `Medusa\Helpers\Frontend\Twig` and `Medusa\Helpers\Frontend\Vite`.

## Creating Twig

A Twig object is created with the `Frontend::twig($entity)` method, where `$entity` is the name of a directory inside one of the registered frontend source directories from `www/config/frontend.json`:

```php
use Medusa\Helpers\Frontend;

$twig = Frontend::twig('themes');
```

The `twig()` method returns a `Medusa\Helpers\Frontend\Twig` object.

## Creating Vite

A Vite object is created with the `Frontend::vite($entity)` method, where `$entity` is the name of a directory inside one of the registered frontend source directories from `www/config/frontend.json`:

```php
use Medusa\Helpers\Frontend;

$vite = Frontend::vite('themes');
```

The `vite()` method returns a `Medusa\Helpers\Frontend\Vite` object.

## Combined usage

Through the facade, a page can be assembled in a mixed approach: register a Twig template, include Vite fragments, and get the final HTML.

```php
use Medusa\Helpers\Frontend;

$html = Frontend::twig('themes')
    ->include('default', [
        'html' => [
            'lang' => 'en',
        ],
        'head' => [
            'title' => 'Greeting',
        ],
    ])
    ->with(
        Frontend::vite('themes')->include('default', [
            'title' => 'Welcome!',
            'subTitle' => 'This is the greeting page!',
        ])
    )
    ->html(true);
```

## Related pages

- **Helpers -> Twig** — detailed description of `Medusa\Helpers\Frontend\Twig`;
- **Helpers -> Vite** — detailed description of `Medusa\Helpers\Frontend\Vite`.
