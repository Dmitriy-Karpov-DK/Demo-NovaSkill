# Directories

`Medusa\Storage\Directory` provides methods for creating, checking, and deleting directories in the application storage.

> [!WARNING]
> **Attention**
>
> By default, directories are created inside the `www/storage/` directory.
>
> If needed, the base path can be changed through the `STORAGE_ROOT_PATH` parameter in the `.env` file.

## Initialization

To start working, create a class instance and pass the directory name to the constructor:

```php
use Medusa\Storage\Directory;

$directory = new Directory('reports');
```

After that, you can work with the directory through the `$directory` variable.

> [!WARNING]
> **Important**
>
> The class is designed for an already initialized application: by the time the object is created, `ROOT_FULL_PATH` and the `STORAGE_ROOT_PATH` parameter must be available. If they are not defined, the constructor will throw an exception:
>
> - `LogicException` with the text `ROOT_FULL_PATH is not defined` if the `ROOT_FULL_PATH` constant is not initialized;
> - `LogicException` with the text `STORAGE_ROOT_PATH is not configured` if the `STORAGE_ROOT_PATH` parameter is not configured.

## Creating a Directory

```php
$created = $directory->create();

if ($created) {
    echo 'Directory "reports" created';
} else {
    echo 'Failed to create directory "reports"';
}
```

## Checking Directory Existence

```php
$exists = $directory->exists();

if ($exists) {
    echo 'Directory "reports" exists';
} else {
    echo 'Directory "reports" does not exist';
}
```

## Getting the Full Path

```php
$directoryPath = $directory->path();

echo $directoryPath;
```

## Deleting a Directory

```php
$removed = $directory->remove();

if ($removed) {
    echo 'Directory "reports" deleted';
} else {
    echo 'Failed to delete directory "reports"';
}
```

> [!TIP]
> **Tip**
>
> The method deletes only an empty directory.
