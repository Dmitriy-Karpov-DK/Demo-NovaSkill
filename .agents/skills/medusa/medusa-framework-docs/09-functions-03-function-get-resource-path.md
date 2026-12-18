# get_resource_path

The `get_resource_path($file)` function adds a version parameter to the file path based on the last modification time.

> [!WARNING]
> **Important**
>
> If the file does not exist, the function returns the original path without the modification-time query suffix.

## Example

**Code/Result:**

```php
$stylePath = get_resource_path('/assets/css/style.css');

echo $stylePath;
```

```plaintext
/assets/css/style.css?1774682098
```
