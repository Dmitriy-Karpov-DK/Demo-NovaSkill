# Twig template

A Twig template is the final HTML skeleton of the page.

## Twig filename

Twig filenames are set in `src[].twig.entries` of `www/config/frontend.json`. Values are specified in priority order. In the standard configuration, the list contains `index.html.twig`, `index.html`, `template.html.twig`, `template.html`, `view.html.twig`, and `view.html`. File inclusion and context passing are performed on the backend side.

## Typical template structure

The template usually uses sections for HTML attributes, head, and body:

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
