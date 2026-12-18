# Database

`Medusa\DataBase\PDO` is used to work with the database.

## Class Initialization

If the `BOOTSTRAP_PDO_AUTOCONNECT` parameter is enabled in configuration, the database object is already available in the global `$PDO` variable.

For a separate CLI script or worker, the final autoconnect flag can also be overridden with the special PHP constant `BOOTSTRAP_OVERRIDE_PDO_AUTOCONNECT` before including `www/medusa/index.php`. If this constant is defined, it has priority over the `BOOTSTRAP_PDO_AUTOCONNECT` configuration parameter.

```php
/** @var Medusa\DataBase\PDO $PDO */

global $PDO;
```

The standard PDO methods are available in the `$PDO` variable, as well as the additional `$PDO->execute($query, $data = null)` method.

## Simple Data Selection Query

**Code/Result:**

```php
$statement = $PDO->execute('SELECT * FROM users');
$users = $statement->fetchAll();

echo print_r($users, true);
```

```plaintext
Array
(
  [0] => Array
    (
      [id] => 1
      [created_at] => 2026-03-24 11:21:46
      [updated_at] => 2026-03-24 11:21:46
      [email] => ivanov@mail.ru
      [email_verified_at] => 2026-03-24 16:22:28
      [password] => $2y$12$JHVe53hDKgjGSEL04Ly.dOJUvpbj2zDlG81uCfb0CjqCU7iIEHkRi
    )
  [1] => Array
    (
      [id] => 2
      [created_at] => 2026-03-24 11:22:12
      [updated_at] => 2026-03-24 11:22:12
      [email] => petrov@mail.ru
      [email_verified_at] => 
      [password] => $2y$12$b1HZqBt99UqaiPBoI4pV6.seQcCoKdfvlI3cM0olyeA/yJrFSnqK2
    )
  [2] => Array
    (
      [id] => 3
      [created_at] => 2026-03-24 11:22:50
      [updated_at] => 2026-03-24 11:22:50
      [email] => sidorov@mail.ru
      [email_verified_at] => 2026-03-24 17:22:17
      [password] => $2y$12$LSTYGoPI.eGmS773kKvLFeBnoNPXu6U7bj8F1tzo9ORuILRTps/bK
    )
)
```

## Query with Positional Placeholders

**Code/Result:**

```php
$statement = $PDO->execute('SELECT * FROM users WHERE id = ? OR id = ?', [1, 3]);
$users = $statement->fetchAll();

echo print_r($users, true);
```

```plaintext
Array
(
  [0] => Array
    (
      [id] => 1
      [created_at] => 2026-03-24 11:21:46
      [updated_at] => 2026-03-24 11:21:46
      [email] => ivanov@mail.ru
      [email_verified_at] => 2026-03-24 16:22:28
      [password] => $2y$12$JHVe53hDKgjGSEL04Ly.dOJUvpbj2zDlG81uCfb0CjqCU7iIEHkRi
    )
  [1] => Array
    (
      [id] => 3
      [created_at] => 2026-03-24 11:22:50
      [updated_at] => 2026-03-24 11:22:50
      [email] => sidorov@mail.ru
      [email_verified_at] => 2026-03-24 17:22:17
      [password] => $2y$12$LSTYGoPI.eGmS773kKvLFeBnoNPXu6U7bj8F1tzo9ORuILRTps/bK
    )
)
```

## Query with Named Placeholders

**Code/Result:**

```php
$statement = $PDO->execute('SELECT * FROM users WHERE id = :firstId OR id = :secondId', [
    ':firstId' => 1,
    ':secondId' => 3,
]);
$users = $statement->fetchAll();

echo print_r($users, true);
```

```plaintext
Array
(
  [0] => Array
    (
      [id] => 1
      [created_at] => 2026-03-24 11:21:46
      [updated_at] => 2026-03-24 11:21:46
      [email] => ivanov@mail.ru
      [email_verified_at] => 2026-03-24 16:22:28
      [password] => $2y$12$JHVe53hDKgjGSEL04Ly.dOJUvpbj2zDlG81uCfb0CjqCU7iIEHkRi
    )
  [1] => Array
    (
      [id] => 3
      [created_at] => 2026-03-24 11:22:50
      [updated_at] => 2026-03-24 11:22:50
      [email] => sidorov@mail.ru
      [email_verified_at] => 2026-03-24 17:22:17
      [password] => $2y$12$LSTYGoPI.eGmS773kKvLFeBnoNPXu6U7bj8F1tzo9ORuILRTps/bK
    )
)
```

## Query with offset and limit

**Code/Result:**

```php
$statement = $PDO->execute('SELECT * FROM users LIMIT ?, ?', [0, 2]);
$users = $statement->fetchAll();

echo print_r($users, true);
```

```plaintext
Array
(
  [0] => Array
    (
      [id] => 1
      [created_at] => 2026-03-24 11:21:46
      [updated_at] => 2026-03-24 11:21:46
      [email] => ivanov@mail.ru
      [email_verified_at] => 2026-03-24 16:22:28
      [password] => $2y$12$JHVe53hDKgjGSEL04Ly.dOJUvpbj2zDlG81uCfb0CjqCU7iIEHkRi
    )
  [1] => Array
    (
      [id] => 2
      [created_at] => 2026-03-24 11:22:12
      [updated_at] => 2026-03-24 11:22:12
      [email] => petrov@mail.ru
      [email_verified_at] => 
      [password] => $2y$12$b1HZqBt99UqaiPBoI4pV6.seQcCoKdfvlI3cM0olyeA/yJrFSnqK2
    )
)
```

## Query with Passing an Array to IN

**Code/Result:**

```php
$statement = $PDO->execute('SELECT * FROM users WHERE id IN (?l)', [
    'list' => [1, 3],
]);
$users = $statement->fetchAll();

echo print_r($users, true);
```

```plaintext
Array
(
  [0] => Array
    (
      [id] => 1
      [created_at] => 2026-03-24 11:21:46
      [updated_at] => 2026-03-24 11:21:46
      [email] => ivanov@mail.ru
      [email_verified_at] => 2026-03-24 16:22:28
      [password] => $2y$12$JHVe53hDKgjGSEL04Ly.dOJUvpbj2zDlG81uCfb0CjqCU7iIEHkRi
    )
  [1] => Array
    (
      [id] => 3
      [created_at] => 2026-03-24 11:22:50
      [updated_at] => 2026-03-24 11:22:50
      [email] => sidorov@mail.ru
      [email_verified_at] => 2026-03-24 17:22:17
      [password] => $2y$12$LSTYGoPI.eGmS773kKvLFeBnoNPXu6U7bj8F1tzo9ORuILRTps/bK
    )
)
```

## Data Insert Query

**Code/Result:**

```php
$statement = $PDO->execute('INSERT INTO users (?c) VALUES (?v)', [
    'columns' => ['email', 'password'],
    'values' => [
        'komarov@mail.ru',
        '$2y$12$9u6UAR0qpa5tH/ExpbsJR.FE7HZeccjRhMs.2WzxTpLDTcHhbs4iW',
    ],
]);
$affectedRows = $statement->rowCount();

echo $affectedRows;
```

```plaintext
1
```

## Data Update Query

**Code/Result:**

```php
$statement = $PDO->execute('UPDATE users SET ?d WHERE id = :id', [
    'data' => [
        'updated_at' => date('Y-m-d H:i:s'),
        'email_verified_at' => '2026-03-24 16:48:39',
    ],
    'id' => 4,
]);
$affectedRows = $statement->rowCount();

echo $affectedRows;
```

```plaintext
1
```

> [!WARNING]
> **Important**
>
> In SQL templates `?c` and `?d`, use only simple column identifiers: Latin letters, digits, and `_`, and the name must not start with a digit. Expressions, aliases, names with dots, and other compound constructs are not supported and lead to an `InvalidArgumentException` with the text `Invalid identifier: {identifier}`.
>
> For the `?l`, `?c`, `?v`, and `?d` templates, pass only correctly formed arrays: for `?l`, a `list` array is required; for `?c` and `?v`, `columns` and `values` arrays of equal length are required; for `?d`, a non-empty `data` array is required.
>
> The `execute()` method can throw an `InvalidArgumentException` with the following texts:
>
> - `columns and values count mismatch`
> - `Unknown SQL mask: ?{mask}`
> - `SQL masks ?c and ?v must be used together`
> - `SQL masks ?c and ?v require non-empty data`
> - `SQL mask ?d requires non-empty data`
> - `SQL mask ?l requires array list`
> - `SQL mask ?l requires non-empty data`
> - `Invalid identifier: {identifier}`
> - `SQL query mixes named and positional placeholders`
> - `Empty named parameter key`
> - `Bindings were provided, but query has no placeholders`
> - `Named placeholders require named bindings only`
> - `Missing named bindings: :name1, :name2, ...`
> - `Extra named bindings: :name1, :name2, ...`
> - `Positional placeholders require positional bindings only`
> - `Positional bindings count mismatch`
>
> If the SQL query cannot be prepared, the method can also throw a `RuntimeException` with the text `Failed to prepare SQL statement`.
>
> Nested arrays inside `data`, `list`, and `values` are not serialized automatically, so for JSON columns and other compound values, prepare data explicitly by hand.
>
> The `?l` template expands into the required number of positional `?` placeholders according to the size of the `list` array.
