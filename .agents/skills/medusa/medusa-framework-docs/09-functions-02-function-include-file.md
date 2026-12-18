# include_file

The `include_file($file, $callback = null, $required = true)` function includes a file and, if necessary, passes the result to a callback.

- `$file` — path to the file relative to `ROOT_FULL_PATH`;
- `$callback` — optional callback function;
- `$required` — required-file flag.

> [!WARNING]
> **Important**
>
> By default, the file is considered required. If the file is not found and `$required = true`, the function will throw a `RuntimeException` with the text `Required file not found: {file}`.
>
> If the file is not found and `$required = false`, the function will return `null`, pass the `false` flag to the callback, and write a `RuntimeException` with the text `File not found: {file}` to the log using the `write_log_throwable()` function.

## Example with callback

```php
include_file('/app/lang/ru/main.php', function (bool $status, $data) {
    if ($status) {
        echo 'File "/app/lang/ru/main.php" included';
        echo PHP_EOL;
        echo 'File contents: ' . print_r($data, true);
    } else {
        echo 'Failed to include file "/app/lang/ru/main.php"';
    }
});
```

Two arguments are passed to the callback: the successful-inclusion flag `$status` and any value `$data` returned by the included file.

## Example without callback

```php
$messages = include_file('/app/lang/ru/main.php');

echo 'File contents: ' . print_r($messages, true);
```

## Optional file

```php
$messages = include_file('/app/lang/ru/optional.php', function (bool $status, $data) {
    if (!$status) {
        echo 'Optional file not found';
    }
}, false);

echo 'File contents: ' . print_r($messages, true);
```
