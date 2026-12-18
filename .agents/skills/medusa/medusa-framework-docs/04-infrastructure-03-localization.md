# Localization

`Medusa\Lang\Loc` loads message dictionaries and lets you get strings by key.

## Adding Localization Files

Use the `Medusa\Lang\Loc::addFile($file)` method to register language files:

```php
Medusa\Lang\Loc::addFile('/app/lang/ru/main.php');
Medusa\Lang\Loc::addFile('/app/lang/ru/blog.php');
```

> [!WARNING]
> **Important**
>
> Register localization files before the automatic `Medusa\Lang\Loc::init()` call. For early user initialization, you can use the `www/init.php` file, which is included at application startup before localization initialization.
>
> The path is automatically prefixed with the value from the `ROOT_FULL_PATH` constant. If the constant is not defined, `Loc::addFile($file)` will throw a `LogicException` with the text `ROOT_FULL_PATH is not defined`.
>
> The file must exist at the time of registration; otherwise, `Loc::addFile($file)` will throw an `InvalidArgumentException` with the text `File "{file}" not found`.

> [!TIP]
> **Example file structure**
>
> The paths below are shown for an example user directory `www/app/`. With a different autoloader configuration, the directory with localization files may differ.
>
> **www/app/lang/ru/main.php**
>
> ```php
> return [
>     'MAIN_TITLE' => 'Home',
>     'MAIN_DESCRIPTION' => 'Service home page',
> ];
> ```
>
> **www/app/lang/ru/blog.php**
>
> ```php
> return [
>     'BLOG_TITLE' => 'Blog',
>     'BLOG_DESCRIPTION' => 'Blog page',
> ];
> ```

## File Initialization

File initialization happens automatically at the start of application loading by calling the `Medusa\Lang\Loc::init()` method.

> [!WARNING]
> **Important**
>
> During initialization, only files that return a non-empty array are added to the dictionary. If a file returns an empty array or a value of another type, it will be skipped, and a `RuntimeException` with the text `Content not found: {file}` will be written to the error log.

## Getting Messages

To get a string, use the `Medusa\Lang\Loc::getMessage($key, $default = null)` method.

```php
echo Medusa\Lang\Loc::getMessage('MAIN_TITLE');
echo PHP_EOL;
echo Medusa\Lang\Loc::getMessage('MAIN_DESCRIPTION');
echo PHP_EOL;
echo Medusa\Lang\Loc::getMessage('BLOG_TITLE');
echo PHP_EOL;
echo Medusa\Lang\Loc::getMessage('BLOG_DESCRIPTION');
echo PHP_EOL;
echo Medusa\Lang\Loc::getMessage('OTHER', 'Default value');
```
