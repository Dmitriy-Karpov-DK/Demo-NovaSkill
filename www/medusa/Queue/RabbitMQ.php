<?php

namespace Medusa\Queue;

use Closure;
use InvalidArgumentException;
use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Wire\AMQPTable;
use RuntimeException;
use Throwable;
use UnexpectedValueException;

class RabbitMQ
{
    protected ?AMQPStreamConnection $connection = null;

    protected ?AMQPChannel $channel = null;

    public function __construct()
    {
        $this->connection = new AMQPStreamConnection(
            env('RMQ_HOST'),
            env('RMQ_PORT'),
            env('RMQ_USER'),
            env('RMQ_PASS'),
            env('RMQ_VHOST')
        );

        $this->channel = $this->connection->channel();
    }

    public function __destruct()
    {
        try {
            if ($this->channel && $this->channel->is_open()) {
                $this->channel->close();
            }
        } finally {
            try {
                if ($this->connection && $this->connection->isConnected()) {
                    $this->connection->close();
                }
            } finally {
                $this->channel = null;
                $this->connection = null;
            }
        }
    }

    public function declare(string $queue = '', bool $passive = false, bool $durable = false, bool $exclusive = false, bool $autoDelete = false, array|AMQPTable $arguments = []): string
    {
        [$queue, ,] = $this->channel->queue_declare($queue, $passive, $durable, $exclusive, $autoDelete, false, $arguments);

        return $queue;
    }

    public function qos(int $prefetchSize = 0, int $prefetchCount = 1, bool $global = false): mixed
    {
        return $this->channel->basic_qos($prefetchSize, $prefetchCount, $global);
    }

    public function publish(string $queue, array $payload, array $props = [], string $exchange = '', bool $mandatory = false): self
    {
        $payload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($payload === false) {
            throw new RuntimeException('RabbitMQ payload encode error: ' . json_last_error_msg());
        }

        $props['content_type'] = 'application/json';

        $this->channel->basic_publish(new AMQPMessage($payload, $props), $exchange, $queue, $mandatory);

        return $this;
    }

    public function consume(string $queue, Closure $handler, bool $exclusive = false): string
    {
        if ($queue === '') {
            throw new InvalidArgumentException('Queue name is empty');
        }

        return $this->channel->basic_consume($queue, '', false, false, $exclusive, false, function (AMQPMessage $msg) use ($handler) {
            try {
                $payload = json_decode($msg->getBody(), true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new UnexpectedValueException('RabbitMQ payload decode error: ' . json_last_error_msg());
                }

                $handlerResult = call_user_func($handler, $payload, $msg);
            } catch (Throwable $throwable) {
                write_log_throwable($throwable);

                // Сообщаем RabbitMQ, что сообщение не было обработано и отбрасываем его с очереди
                $msg->nack(false, false);

                return;
            }

            if (is_null($handlerResult)) {
                return;
            }

            if ($handlerResult) {
                // Сообщаем RabbitMQ, что текущее сообщение было обработано и удаляем его из очереди
                $msg->ack(false);
            } else {
                // Сообщаем RabbitMQ, что текущее сообщение не было обработано и возвращаем его в очередь
                $msg->nack(true, false);
            }
        });
    }

    public function cancel(string $consumerTag, bool $nowait = false): mixed
    {
        return $this->channel->basic_cancel($consumerTag, $nowait);
    }

    public function tick(): void
    {
        if (!$this->channel || !$this->channel->is_consuming()) {
            return;
        }

        $this->channel->wait(null, true);
    }

    public function wait(float|int $timeout = 0): void
    {
        if (!$this->channel || !$this->channel->is_consuming()) {
            return;
        }

        $this->channel->wait(null, false, $timeout);
    }
}
