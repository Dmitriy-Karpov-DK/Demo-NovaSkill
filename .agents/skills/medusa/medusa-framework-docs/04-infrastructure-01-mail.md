# Mail

`Medusa\Mail\Mail` is responsible for composing and sending emails.

## Initialization

Create a class instance and pass the recipient address, subject, and email body:

```php
use Medusa\Mail\Mail;

$mail = new Mail('vadim.valeev@mail.ru', 'Registration confirmation', '
  <h1>Welcome</h1>
  <p>Your account has been created successfully.</p>
');
```

After that, you can configure the email through the `$mail` variable.

> [!WARNING]
> **Important**
>
> By default, the email is created with the `Content-Type: text/plain; charset=utf-8` header. If the email body contains HTML markup, explicitly set the header value to `text/html; charset=utf-8` before sending; otherwise, HTML will be sent as plain text.
>
> The constructor validates the recipient address through `Medusa\Helpers\Email` and throws an `InvalidArgumentException` with the text `Invalid email` if the address is invalid or belongs to a fake domain.
>
> For correct email initialization, the `FROM_MAIL` and `REPLY_TO_MAIL` configuration parameters must be configured because they are used when forming standard email headers.

## Adding a Header

The `$mail->addHeader($key, $value)` method adds a header to the email.

```php
$mail->addHeader('Content-Type', 'text/html; charset=utf-8');
```

> [!WARNING]
> **Important**
>
> Empty `$key` and `$value` values are not allowed and lead to `InvalidArgumentException` exceptions with the messages `Mail key is empty`/`Mail value is empty`.

## Adding a Parameter

The `$mail->addParam($param)` method adds a parameter to the email.

```php
$mail->addParam('-ODeliveryMode=d');
```

> [!WARNING]
> **Important**
>
> An empty `$param` value is not allowed and leads to an `InvalidArgumentException` with the message `Mail param is empty`.

## Adding an Attachment

```php
$mail->addAttachment(ROOT_FULL_PATH . env('STORAGE_ROOT_PATH') . '/attachments/banner', 'welcome-banner.png');
```

> [!WARNING]
> **Important**
>
> The `addAttachment()` method expects an existing and readable file. If the file is missing or not readable, an `InvalidArgumentException` will be thrown with the text `File does not exist or is not readable: {file}`.
>
> If the file exists but could not be read, the method will throw a `RuntimeException` with the text `Mail attachment read error: {file}`.

> [!TIP]
> **Tip**
>
> If the base storage directory has been changed through `STORAGE_ROOT_PATH`, the attachment path must also be built with this parameter in mind.

## Sending an Email

```php
$sent = $mail->send();

if ($sent) {
    echo 'Email accepted for sending';
} else {
    echo 'Failed to send email';
}
```
