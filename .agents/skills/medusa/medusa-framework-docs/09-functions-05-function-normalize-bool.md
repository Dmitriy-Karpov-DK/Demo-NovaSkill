# normalize_bool

The `normalize_bool($value)` function tries to convert a value to `bool` and returns `null` if normalization is impossible.

- Values `true`, `1`, `'1'`, `'true'`, `'y'`, `'yes'`, and `'on'` are converted to `true`.
- Values `false`, `0`, `'0'`, `'false'`, `'n'`, `'no'`, and `'off'` are converted to `false`.

> [!WARNING]
> **Important**
>
> Before comparison, string values are automatically trimmed with `trim()` and converted to lowercase. Unsupported values, for example `'maybe'`, an empty string, `null`, an array, or an object, are converted to `null`.
