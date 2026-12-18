# RabbitMQ

`Medusa\Queue\RabbitMQ` is used to send and process messages through a RabbitMQ server.

## Class Initialization

If the `BOOTSTRAP_RMQ_AUTOCONNECT` parameter is enabled in configuration, the RabbitMQ object is already available in the global `$RMQ` variable.

For a separate CLI script or worker, the final autoconnect flag can also be overridden with the special PHP constant `BOOTSTRAP_OVERRIDE_RMQ_AUTOCONNECT` before including `www/medusa/index.php`. If this constant is defined, it has priority over the `BOOTSTRAP_RMQ_AUTOCONNECT` configuration parameter.

```php
/** @var Medusa\Queue\RabbitMQ $RMQ */

global $RMQ;
```

> [!WARNING]
> **Important**
>
> When the object is created, the RabbitMQ connection and AMQP channel are opened immediately in the constructor. If the server is unavailable, an error will occur already at the object initialization stage.

## Declaring a Queue

The `$RMQ->declare($queue = '', $passive = false, $durable = false, $exclusive = false, $autoDelete = false, $arguments = [])` method declares a queue through RabbitMQ and returns the declared queue name.

- `$queue` is the queue name; if an empty string is passed, RabbitMQ generates the queue name itself.
- `$passive`: when `true`, RabbitMQ only checks that the queue exists and does not create it.
- `$durable`: when `true`, the queue survives a RabbitMQ restart.
- `$exclusive`: when `true`, the queue is available only to the current connection and is deleted when that connection closes.
- `$autoDelete`: when `true`, the queue is deleted after the last consumer disconnects.
- `$arguments` contains additional AMQP queue arguments as an `array` or `AMQPTable`.

> [!WARNING]
> **Important**
>
> With `$passive = true`, checking a missing queue ends with an AMQP error, and RabbitMQ closes the current channel. To continue working after that error, create a new `Medusa\Queue\RabbitMQ` instance.
>
> Re-declaring an existing queue is safe only when the `$durable`, `$exclusive`, `$autoDelete`, and `$arguments` parameters match. If the parameters differ, RabbitMQ will close the channel with an error.

> [!TIP]
> **For Reference**
>
> By default, a non-durable queue is declared: `$durable = false` and `$autoDelete = false`. For temporary reply queues, an empty queue name, `$exclusive = true`, and `$autoDelete = true` are commonly used.
>
> For `$arguments`, you can pass data as an `AMQPTable`:
>
> ```php
> $arguments = new PhpAmqpLib\Wire\AMQPTable([
>     'x-message-ttl' => 60000,
> ]);
>
> $RMQ->declare('queue', arguments: $arguments);
> ```
>
> If a regular array is passed in `$arguments`, values must use the typed format `['I', 60000]`:
>
> ```php
> $RMQ->declare('queue', arguments: [
>     'x-message-ttl' => ['I', 60000],
> ]);
> ```

## Sending a Message

The `$RMQ->publish($queue, $payload, $props = [], $exchange = '', $mandatory = false)` method publishes a JSON message to RabbitMQ and returns the current object.

- `$queue` is the name of the queue where the message will be published.
- `$payload` is the message body as an array.
- `$props` contains message properties.
- `$exchange` is the exchange name; an empty string means the default exchange.
- `$mandatory`: when `true`, RabbitMQ must return an unroutable message to the sender.

> [!WARNING]
> **Important**
>
> On message body serialization error, the method throws a `RuntimeException` with the text `RabbitMQ payload encode error: {message}`.

> [!TIP]
> **For Reference**
>
> `$props` uses only supported properties: `content_type`, `content_encoding`, `application_headers`, `delivery_mode`, `priority`, `correlation_id`, `reply_to`, `expiration`, `message_id`, `timestamp`, `type`, `user_id`, `app_id`, and `cluster_id`. Unknown keys are ignored.

```php
$RMQ->declare('queue');

$RMQ->publish('queue', ['id' => 1, 'text' => 'Welcome!'], [
    'delivery_mode' => PhpAmqpLib\Message\AMQPMessage::DELIVERY_MODE_PERSISTENT,
]);
```

## Configuring QoS

The `$RMQ->qos($prefetchSize = 0, $prefetchCount = 1, $global = false)` method sets message delivery parameters for a consumer.

- `$prefetchSize` is the size limit for unacknowledged messages in bytes; `0` means no limit.
- `$prefetchCount` is the count limit for unacknowledged messages; `1` processes messages one by one.
- `$global`: when `false`, RabbitMQ applies the limit separately to each new consumer on the channel; when `true`, the limit is applied to the channel.

## Consuming Messages

The `$RMQ->consume($queue, $handler, $exclusive = false)` method registers a consumer for a queue and returns its consumer tag.

- `$queue` is the name of the queue from which the consumer will receive messages.
- `$handler` is a callback handler that receives the payload array and a `PhpAmqpLib\Message\AMQPMessage` object; when it returns `true`, the message is removed from the queue, when it returns `false`, the message is returned back to the queue, and when it returns `null`, the wrapper does not call `ack`/`nack`.
- `$exclusive`: when `true`, RabbitMQ registers an exclusive consumer and does not allow other consumers to access this queue while it is active.

> [!WARNING]
> **Important**
>
> With an empty queue name, the method throws an `InvalidArgumentException` with the text `Queue name is empty`.
>
> On message body deserialization error, the method writes an `UnexpectedValueException` with the text `RabbitMQ payload decode error: {message}` to the log, then discards the message from the queue.
>
> If the handler manually calls `$msg->ack()` or `$msg->nack()`, it must return `null` so the wrapper does not send a repeated confirmation for the same message.
>
> If the handler returns `null` and does not manually acknowledge the message, the message remains unacknowledged. With `qos()` enabled, this may stop delivery of the next messages to that consumer.

### Preparing a PHP Script for Listening to a Queue

The examples below use the `www/app/` directory as an example user directory. With a different autoloader configuration, the path to user workers will differ.

```php
define('BOOTSTRAP_OVERRIDE_PDO_AUTOCONNECT', false);
define('BOOTSTRAP_OVERRIDE_REDIS_AUTOCONNECT', false);
define('BOOTSTRAP_OVERRIDE_RMQ_AUTOCONNECT', true);

require_once __DIR__ . '/../../../medusa/index.php';

global $RMQ;

$RMQ->declare('queue');
$RMQ->qos();

$RMQ->consume('queue', function (array $payload, PhpAmqpLib\Message\AMQPMessage $msg): bool {
    echo $payload['text'] . PHP_EOL;

    return true;
});

while (true) {
    $RMQ->wait();
}
```

## Canceling a Consumer

The `$RMQ->cancel($consumerTag, $nowait = false)` method cancels a registered consumer on the current channel.

- `$consumerTag` is the consumer tag received from `$RMQ->consume()`.
- `$nowait`: when `true`, the method does not wait for a `basic.cancel-ok` confirmation from RabbitMQ.

```php
$RMQ->declare('queue');

$consumerTag = $RMQ->consume('queue', function (array $payload): bool {
    // ...

    return true;
});

$RMQ->cancel($consumerTag);
```

## Processing a Registered Consumer

The `$RMQ->tick()` method performs one non-blocking processing step for an active consumer and exits.

The `$RMQ->wait($timeout = 0)` method waits for one RabbitMQ event and passes the message to the registered consumer.

- `$timeout` is the message wait timeout in seconds.

> [!WARNING]
> **Important**
>
> The value `0` means blocking wait without a time limit.

```php
$RMQ->tick();
```

```php
try {
    $RMQ->wait(1);
} catch (PhpAmqpLib\Exception\AMQPTimeoutException $exception) {
    echo 'No new messages' . PHP_EOL;
}
```

## Adding a Task for Listening to a Queue

To run a worker through cron, you can add a line to `.docker/etc/crontab` and use `flock -n`, for example:

```plaintext
*/1 * * * * www-data flock -n /tmp/rmq-worker.lock /usr/local/bin/php /var/www/html/app/cli/queue/rmq_worker.php >> /var/log/cron.log 2>&1
```

In this example, `flock -n /tmp/rmq-worker.lock` will not allow a duplicate worker copy to start if the previous process is still running. If the process finishes or crashes, cron will start it again on the next schedule trigger.

> [!TIP]
> **Tip**
>
> If you need to run multiple copies of the same worker, use a separate startup line and a separate lock file for each copy.
>
> ```plaintext
> */1 * * * * www-data flock -n /tmp/rmq-worker-1.lock /usr/local/bin/php /var/www/html/app/cli/queue/rmq_worker.php >> /var/log/cron.log 2>&1
> ```
>
> ```plaintext
> */1 * * * * www-data flock -n /tmp/rmq-worker-2.lock /usr/local/bin/php /var/www/html/app/cli/queue/rmq_worker.php >> /var/log/cron.log 2>&1
> ```

## Acknowledging Message Processing

If the callback returns `true`, the message is acknowledged and removed from the queue.

```php
$RMQ->declare('queue');
$RMQ->qos();

$RMQ->consume('queue', function (array $payload): bool {
    // ...

    return true;
});

while (true) {
    $RMQ->wait();
}
```

## Requeuing a Message

If the callback returns `false`, the message is considered unprocessed and is returned to the queue for reprocessing.

```php
$RMQ->declare('queue');
$RMQ->qos();

$RMQ->consume('queue', function (array $payload): bool {
    // ...

    return false;
});

while (true) {
    $RMQ->wait();
}
```

## Processing Error

If the callback throws an exception during processing or the message body cannot be decoded, the error is logged, and the message is discarded from the queue.

```php
$RMQ->declare('queue');
$RMQ->qos();

$RMQ->consume('queue', function (array $payload): bool {
    throw new Exception('Queue is unavailable');
});

while (true) {
    $RMQ->wait();
}
```

## Manually Acknowledging a Message

If you need to control acknowledgement manually, use the `AMQPMessage` object in the second callback argument and return `null`.

```php
$RMQ->declare('queue');
$RMQ->qos();

$RMQ->consume('queue', function (array $payload, PhpAmqpLib\Message\AMQPMessage $msg) {
    if (!empty($payload['skip'])) {
        $msg->nack(false, false);

        return null;
    }

    $msg->ack(false);

    return null;
});

while (true) {
    $RMQ->wait();
}
```
