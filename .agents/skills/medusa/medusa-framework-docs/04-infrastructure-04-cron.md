# Cron

In the Medusa framework, cron tasks are configured at the Docker environment level: the schedule is defined in the `.docker/etc/crontab` file, and the `cron` service is started inside the `web` container.

## Adding a Task

Open the `.docker/etc/crontab` file and add a task in classic `crontab` format, for example:

```plaintext
*/10 * * * * www-data /usr/local/bin/php /var/www/html/app/cli/cron/check_mails.php >> /var/log/cron.log 2>&1
```

## Preparing a PHP Script

The example below uses the `www/app/` directory as an example user directory. With a different autoloader configuration, the path to user CLI scripts will differ.

```php
require_once __DIR__ . '/../../../medusa/index.php';

use Medusa\Mail\Mail;

$mail = new Mail('vadim.valeev@mail.ru', 'Cron check', 'Task completed');
$mail->send();
```

> [!TIP]
> **For Reference**
>
> In CLI scripts, after including `www/medusa/index.php`, the global `$SERVER` and `$REQUEST` objects are not created.

## Applying Changes

After each change to the `.docker/etc/crontab` file, remember to rebuild the container because crontab is registered during the image build stage:

```bash
docker compose up -d --build
```

> [!TIP]
> **Tip**
>
> By default, the `.docker/etc/crontab` file is empty. Fill it only in projects that really need background tasks.
