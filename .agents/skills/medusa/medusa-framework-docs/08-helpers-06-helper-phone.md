# Phone number

`Medusa\Helpers\Phone` helps normalize a phone number and prepare it for storage and formatted output.

## Initialization

Create a class instance and pass the number, formatting template, country code, and total number length:

```php
use Medusa\Helpers\Phone;

$phone = new Phone('7 995 469 4700', '+x (xxx) xxx xx-xx', '7', 11);
```

## Preparing the number for storage

**Code/Result:**

```php
$phoneForSave = $phone->prepareForSave();

if (!is_null($phoneForSave)) {
    echo $phoneForSave;
} else {
    echo 'The phone number could not be prepared for storage';
}
```

```plaintext
79954694700
```

## Preparing the number for output

**Code/Result:**

```php
$phoneForOutput = $phone->prepareForOutput();

if (!is_null($phoneForOutput)) {
    echo $phoneForOutput;
} else {
    echo 'The phone number could not be prepared for output';
}
```

```plaintext
+7 (995) 469 47-00
```

> [!TIP]
> **For reference**
>
> During formatting, only `x` characters in the template are replaced while digits remain in the number. Extra digits are not output, and extra `x` characters in the template remain as they are.

## Validity check

```php
$isValid = $phone->isValid();

if ($isValid) {
    echo 'The phone number is valid';
} else {
    echo 'The phone number is invalid';
}
```
