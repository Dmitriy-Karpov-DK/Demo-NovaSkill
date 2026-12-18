# Mail Templates

For mail templates, use `Medusa\Frontend\TwigView`.

## Twig Template Structure

Place the template in the frontend directory, for example: `www/frontend/mail/successful_registration/index.html.twig`:

```html
<!doctype html>
<html lang="{{ lang | default('en') }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ title | default('Page') }}</title>
</head>
<body>
<div style="max-width: 500px; padding-left: 5px; padding-right: 5px; ">
{% if caption %}
  <h1 style="padding-top: 26px; margin: 0;  font-size: 32px; font-weight: 700; line-height: 39px;">
    {{ caption }}
  </h1>
{% endif %}
{% if message %}
  <p style="margin: 0; font-size: 16px; line-height: 19px; padding-top: 13px;">
    {{ message }}
  </p>
{% endif %}
{% if comment %}
  <p style="padding-top: 35px; padding-bottom: 34px; margin: 0; font-size: 16px; line-height: 19px">
    {{ comment }}
  </p>
{% endif %}
</div>
</body>
</html>
```

## Rendering a Template to HTML

```php
use Medusa\Frontend;

$twigView = Frontend\TwigView::from('mail');
$result = $twigView->render('successful_registration', [
    'lang' => 'en',
    'title' => 'Registration mail template',
    'caption' => 'Thank you for registering!',
    'message' => 'Your account is ready to use.',
    'comment' => 'Now you can log in to your personal account and configure your profile.',
]);

$html = $result->html;
```

> [!WARNING]
> **Important**
>
> In HTTP requests, the source path for `TwigView` is registered automatically by bootstrap. In CLI, after including `www/medusa/index.php`, the frontend layer is not initialized, so before rendering a mail template you need to manually register the required source path and Twig filename list, for example `Medusa\Frontend\TwigView::addSrcPath(new Medusa\Frontend\Path('/frontend'))` and `Medusa\Frontend\TwigView::setEntries(['mail-template.html.twig', 'mail-template.html'])`.

> [!TIP]
> **Tip**
>
> The template file is selected by the `src[].twig.entries` list from `www/config/frontend.json`. In the standard configuration, the list contains `index.html.twig`, `index.html`, `template.html.twig`, `template.html`, `view.html.twig`, and `view.html`.
