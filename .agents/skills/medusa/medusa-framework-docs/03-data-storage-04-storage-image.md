# Images

`Medusa\Storage\Image` provides methods for basic image processing: cropping, resizing, saving, and rendering to the browser.

## Initialization

Create a class instance and pass the directory name and file name to the constructor:

```php
use Medusa\Storage\Image;

$image = new Image('avatars', 'photo-1');
```

After that, you can work with the image through the `$image` variable.

> [!WARNING]
> **Attention**
>
> The file you pass to the constructor must already exist in the specified directory.
>
> By default, images are searched inside the `www/storage/` directory. If needed, the base path can be changed through the `STORAGE_ROOT_PATH` parameter in the `.env` file.

> [!WARNING]
> **Important**
>
> The class uses the `Imagick` extension and the application storage configuration. The `Image` constructor immediately creates `Medusa\Storage\Directory` and `Medusa\Storage\File` objects.
>
> If by this moment the `ROOT_FULL_PATH` constant is not defined or the `STORAGE_ROOT_PATH` parameter is not configured, `LogicException` exceptions with the texts `ROOT_FULL_PATH is not defined`/`STORAGE_ROOT_PATH is not configured` will be propagated from the `Directory`/`File` constructors.

> [!TIP]
> **Tip**
>
> The class also works with multi-frame images, for example animated GIFs. In this case, cropping and resizing operations are applied to all frames, and saving and rendering are performed for the entire sequence at once.

## Cropping an Image

For cropping, use the `$image->crop($width, $height, $x = 0, $y = 0)` method.

```php
try {
    $cropped = $image->crop(200, 300, 150, 10);

    if ($cropped) {
        echo 'Image cropped';
    } else {
        throw new \RuntimeException('none');
    }
} catch (RuntimeException $exception) {
    echo "Failed to crop image due to: {$exception->getMessage()}";
}
```

> [!WARNING]
> **Important**
>
> In the current implementation, on processing error the method throws a `RuntimeException` with the text `Image crop error: {file}`.

## Resizing

For resizing, use the `$image->resize($width, $height, $blur = 1, $bestFit = false)` method.

```php
try {
    $resized = $image->resize(100, 100, 1, true);

    if ($resized) {
        echo 'Image resized';
    } else {
        throw new \RuntimeException('none');
    }
} catch (RuntimeException $exception) {
    echo "Failed to resize image due to: {$exception->getMessage()}";
}
```

> [!WARNING]
> **Important**
>
> In the current implementation, on processing error the method throws a `RuntimeException` with the text `Image resize error: {file}`.

## Saving Changes

```php
$saved = $image->save();

if ($saved) {
    echo 'Changes saved';
} else {
    echo 'Failed to save changes';
}
```

> [!WARNING]
> **Important**
>
> During saving, the class creates a temporary file and changes permissions on the final image. Errors at these stages lead to `RuntimeException` exceptions with the messages `Temporary image file create error: {file}`/`Image permission set error: {file}`.

## Rendering an Image to the Browser

The `$image->render()` method sends the `Content-Type` HTTP header and the binary image content.

```php
$image->render();
```

> [!WARNING]
> **Important**
>
> If HTTP headers have already been sent by the time `$image->render()` is called, the method will throw a `LogicException` with the text `Headers already sent in {file}:{line}`.
