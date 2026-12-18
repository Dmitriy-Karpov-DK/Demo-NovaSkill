# Files

`Medusa\Storage\File` provides methods for creating, reading, writing, uploading, and deleting files in the application storage.

> [!WARNING]
> **Attention**
>
> By default, files are created inside the `www/storage/` directory.
>
> If needed, the base path can be changed through the `STORAGE_ROOT_PATH` parameter in the `.env` file.

## Initialization

Create a class instance and pass the directory name and file name to the constructor:

```php
use Medusa\Storage\File;

$file = new File('reports', 'march-report.txt');
```

After that, you can work with the file through the `$file` variable.

> [!WARNING]
> **Important**
>
> The class is designed for an already initialized application: by the time the object is created, `ROOT_FULL_PATH` and the `STORAGE_ROOT_PATH` parameter must be available. If they are not defined, the constructor will throw an exception:
>
> - `LogicException` with the text `ROOT_FULL_PATH is not defined` if the `ROOT_FULL_PATH` constant is not initialized;
> - `LogicException` with the text `STORAGE_ROOT_PATH is not configured` if the `STORAGE_ROOT_PATH` parameter is not configured.
>
> The `File` class works only with files. The `reports/` directory must already exist by the time the file is created.

## Creating a File

```php
$created = $file->create();

if ($created) {
    echo 'File "march-report.txt" created';
} else {
    echo 'Failed to create file "march-report.txt"';
}
```

> [!WARNING]
> **Important**
>
> After successful creation, the method tries to set permissions from `STORAGE_FILE_PERMISSIONS`. If setting permissions fails, a `RuntimeException` will be thrown with the text `File permission set error: {file}`.

## Writing Data to a File

For writing, use the `$file->write($content, $isOverwrite = true)` method.

```php
$written = $file->write('March report is ready to send.', false);

if ($written) {
    echo 'Data written to file "march-report.txt"';
} else {
    echo 'Failed to write data to file "march-report.txt"';
}
```

> [!WARNING]
> **Important**
>
> The `$file->write($content, $isOverwrite = true)` method works only with an already existing file. If the file does not exist yet, a `RuntimeException` will be thrown with the text `File does not exist: {file}`.

## Uploading a File

```php
$uploaded = $file->upload('/tmp/phpho5g748g59g0epQZc4S');

if ($uploaded) {
    echo 'File "march-report.txt" uploaded';
} else {
    echo 'Failed to upload file "march-report.txt"';
}
```

> [!WARNING]
> **Attention**
>
> The `march-report.txt` file must not physically exist in the target directory at the moment of upload.

> [!WARNING]
> **Important**
>
> The `$file->upload($file)` method expects an existing source file. If the source file is not found, an `InvalidArgumentException` will be thrown with the text `Source file does not exist: {file}`; if the target file already exists, a `RuntimeException` will be thrown with the text `Target file already exists: {file}`.
>
> After successful copying, the method also tries to set permissions from `STORAGE_FILE_PERMISSIONS`. An error at this stage leads to a `RuntimeException` with the text `File permission set error: {file}`.

## Checking File Existence

```php
$exists = $file->exists();

if ($exists) {
    echo 'File "march-report.txt" exists';
} else {
    echo 'File "march-report.txt" does not exist';
}
```

## Getting the Full Path

```php
$filePath = $file->path();

echo $filePath;
```

## Reading File Contents

```php
try {
    $content = $file->read();

    if (is_string($content)) {
        echo $content;
    } else {
        echo 'Failed to read file "march-report.txt"';
    }
} catch (RuntimeException $exception) {
    echo 'File "march-report.txt" does not exist';
}
```

> [!WARNING]
> **Important**
>
> The `$file->read()` method returns file contents as a string. If the file does not exist, the method throws a `RuntimeException` with the text `File does not exist: {file}`. If an existing file cannot be read through `file_get_contents()`, the method returns `false`.

## Deleting a File

```php
$removed = $file->remove();

if ($removed) {
    echo 'File "march-report.txt" deleted';
} else {
    echo 'Failed to delete file "march-report.txt"';
}
```
