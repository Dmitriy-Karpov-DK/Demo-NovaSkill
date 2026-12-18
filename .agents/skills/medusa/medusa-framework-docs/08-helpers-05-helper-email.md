# Email

`Medusa\Helpers\Email` helps validate an email address and check it for a fake domain.

## Initialization

Create a class instance and pass the email address:

```php
use Medusa\Helpers\Email;

$email = new Email('vadim.valeev@mail.ru');
```

## Getting the address

```php
$address = $email->get();

echo $address;
```

## Validity check

```php
$isValid = $email->isValid();

if ($isValid) {
    echo 'The email address is valid';
} else {
    echo 'The email address is invalid';
}
```

## Fake domain check

> [!TIP]
> **Hint**
>
> Addresses with the `fake.email` domain are considered fake, for example `vadim.valeev@fake.email`. Additional fake domains can be specified in the `FAKE_EMAIL_DOMAIN_LIST` array in `www/config/mail.php`.

```php
$isFake = $email->isFake();

if ($isFake) {
    echo 'The address belongs to a fake domain';
} else {
    echo 'The address does not belong to a fake domain';
}
```
