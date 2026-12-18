# Installation

Framework Medusa is supplied as a compact solution for small and medium projects. This section shows the minimal path from an empty project to the first working route.

> [!WARNING]
> **Important**
>
> The standard Docker image of the framework uses PHP 8.4. If you run Medusa outside Docker, use the same PHP version or newer; otherwise, some framework capabilities may be unavailable.

## Creating the .env file

The project root already contains the `.env.example` file. Copy it to `.env` and, if necessary, adjust the base application parameters:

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
> If you create the `.env` file manually, do not delete the `ENV_FILE = ./.env` line. Docker Compose uses this parameter to mount the selected file into `www/.env`. If the root `.env` is missing, `.env.example` is used for mounting by default.
>
> The storage path in Docker is set by the `STORAGE_ROOT_PATH` parameter: it is used both in the mount source and in the mount target of the web container. If the parameter is not set, the default path `/storage` is used.
>
> If the root `.env` is missing, the database container will use the default values from `docker-compose.yml`, and the web container will load parameters from `www/.env`, mounted from `.env.example`.

> [!TIP]
> **Tips**
>
> In the standard Docker environment, a regular database user `medusa` is created by default. If you want to use a different username or password, set your own values in the `PDO_USER` and `PDO_PASSWORD` parameters before the first start of the database container.
>
> For a real project, it is recommended to set custom values for `PDO_USER` and `PDO_PASSWORD`, and to use a strong password for `PDO_PASSWORD`.

## Configuring msmtp

If the application needs to send mail, fill the `.docker/etc/msmtprc` file with your SMTP server data:

```vbnet
account default

auth on

tls on
tls_starttls off
tls_certcheck off

host mail.medusa.ru
port 465
user app@mail.ru
password qwerty123456

logfile /var/log/msmtp.log
```

> [!WARNING]
> **Important**
>
> The `.docker/etc/msmtprc` file is copied into the container during the image build stage. If you changed it after the first start, rebuild the web image with `docker compose up -d --build`; otherwise, the container will continue to use the old configuration.
>
> Along with `msmtp` configuration, be sure to set correct `FROM_MAIL` and `REPLY_TO_MAIL` values in the `.env` file:
>
> ```ini
> FROM_MAIL = app@mail.ru
> REPLY_TO_MAIL = noreply@mail.ru
> ```
>
> `FROM_MAIL` is used as the `From` header and as the envelope sender (`-f` parameter), so this address must be allowed by your SMTP provider. Usually, the safe option is to specify the same address used in the `user` parameter of the `msmtprc` file, or its confirmed alias.

> [!TIP]
> **Tip**
>
> For basic setup, it is enough to fill the `host`, `port`, `user`, and `password` parameters.

## Preparing the database dump

If the project needs a starter set of tables or test data, add SQL queries to the `.data/dump.sql` file. They will be executed automatically during the first start of the database container.

## Adding a test route

Open the `www/routes/web.php` file and add a minimal route with a Twig template and Vite entry:

```php
use Medusa\Http\Route;
use Medusa\Http\Request;
use Medusa\Http\Response;
use Medusa\Helpers\Frontend;

Route::get('/greeting', function (Request $request) {
  return new Response\Html(
    Frontend::twig('themes')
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
      ->html(true),
    200, false
  );
});
```

Create the `www/frontend/themes/default/index.html.twig` file:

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

Create the `www/frontend/themes/default/entry.js` entry file for a Vue application:

```javascript
import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import DefaultTheme from './DefaultTheme.vue';
import './style.css';

mount('default')
   .state(state)
   .each((node, props) => {
       createApp(DefaultTheme, props).mount(node);
   });
```

Or create the `www/frontend/themes/default/entry.jsx` entry file for a React application:

```jsx
import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createRoot} from 'react-dom/client';
import DefaultTheme from './DefaultTheme.jsx';
import './style.css';

mount('default')
   .state(state)
   .each((node, props) => {
       createRoot(node).render(<DefaultTheme {...props} />);
   });
```

Create the Vue component `www/frontend/themes/default/DefaultTheme.vue`:

```html
<script setup>
const {title, subTitle} = defineProps(['title', 'subTitle']);
</script>

<template>
 <h1>{{ title }}</h1>
 <p>{{ subTitle }}</p>
</template>
```

Or create the React component `www/frontend/themes/default/DefaultTheme.jsx`:

```jsx
export default function DefaultTheme({title, subTitle}) {
  return (
    <>
      <h1>{title}</h1>
      <p>{subTitle}</p>
    </>
  );
}
```

Create the `www/frontend/themes/default/style.css` file:

```css
h1 {
   color: blue;
}

p {
   color: green;
}
```

> [!TIP]
> **For reference**
>
> This file set follows the frontend/backend contract and is suitable as a base scaffold for the first screen.

## Building and starting containers

Run the command in the terminal:

```bash
docker compose up -d --build
```

> [!WARNING]
> **Attention**
>
> On the first image start, you do not need to install dependencies or run the build manually: these actions are defined in the `.docker/entrypoint.sh` file.

### Entering the container

If dependencies or the frontend build need to be updated manually, first enter the web container:

```bash
docker exec -it <container_name> /bin/bash
```

> [!TIP]
> **Tip**
>
> The container name can be viewed with the `docker ps` command (usually it is `<project_name>-web-1`).

#### Installing Composer dependencies

To install PHP packages, run the command inside the container:

```bash
composer install --no-dev --optimize-autoloader
```

#### Installing npm dependencies

To install npm packages, run the command inside the container:

```bash
npm install
```

#### Building the frontend part

After installing npm dependencies, run the frontend build:

```bash
npm run build
```

> [!TIP]
> **Tip**
>
> Repeat the corresponding step only after changing Composer or npm dependencies, or frontend sources.

## Checking the result

Open [http://localhost:8001/greeting/](http://localhost:8001/greeting/) in the browser.

If everything is configured correctly, you will see:

Welcome!

This is the greeting page!

> [!TIP]
> **Tip**
>
> If you do not use some modules yet, for example mail or cron, you do not have to configure them right away.
