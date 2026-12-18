<?php

namespace Medusa\Mail;

use InvalidArgumentException;
use RuntimeException;

class Mail
{
    protected string $email;

    protected string $subject;

    protected string $body;

    protected array $headers = [];

    protected string $params = '';

    protected array $attachments = [];

    protected string $boundary;

    public function __construct(string $email, string $subject, string $body)
    {
        $email = new \Medusa\Helpers\Email($email);
        if (!$email->isValid() || $email->isFake()) {
            throw new InvalidArgumentException('Invalid email');
        }

        $this->email = $email->get();
        $this->subject = mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n");
        $this->body = $body;

        $this->addHeader('MIME-Version', '1.0');
        $this->addHeader('Content-Type', 'text/plain; charset=utf-8');
        $this->addHeader('From', env('FROM_MAIL'));
        $this->addHeader('Reply-To', env('REPLY_TO_MAIL'));
        $this->addParam('-f' . env('FROM_MAIL'));

        $this->boundary = md5(uniqid((string)time(), true));
    }

    public function addHeader(string $key, string $value): void
    {
        if ($key === '') {
            throw new InvalidArgumentException('Mail key is empty');
        }

        if ($value === '') {
            throw new InvalidArgumentException('Mail value is empty');
        }

        $this->headers[$key] = $value;
    }

    public function addParam(string $param): void
    {
        if ($param === '') {
            throw new InvalidArgumentException('Mail param is empty');
        }

        $this->params = trim($this->params . ' ' . $param);
    }

    public function addAttachment(string $filePath, ?string $fileName = null): void
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new InvalidArgumentException('File does not exist or is not readable: ' . $filePath);
        }

        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new RuntimeException('Mail attachment read error: ' . $filePath);
        }

        $this->attachments[] = [
            'name' => $fileName ?? basename($filePath),
            'mime' => mime_content_type($filePath) ?: 'application/octet-stream',
            'content' => chunk_split(base64_encode($content)),
        ];
    }

    public function send(): bool
    {
        $headers = $this->headers;

        if (!empty($this->attachments)) {
            $headers['Content-Type'] = "multipart/mixed; boundary=\"{$this->boundary}\"";
        }

        return mail($this->email, $this->subject, $this->buildMessage(), $headers, $this->params);
    }

    protected function buildMessage(): string
    {
        if (empty($this->attachments)) {
            return $this->body;
        }

        $message = "--{$this->boundary}\r\n";
        $message .= "Content-Type: {$this->headers['Content-Type']}\r\n";
        $message .= "Content-Transfer-Encoding: quoted-printable\r\n\r\n";
        $message .= quoted_printable_encode($this->body) . "\r\n";

        foreach ($this->attachments as $attachment) {
            $encodedName = mb_encode_mimeheader($attachment['name'], 'UTF-8', 'B', "\r\n");

            $message .= "--{$this->boundary}\r\n";
            $message .= "Content-Type: {$attachment['mime']}; name=\"{$encodedName}\"\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n";
            $message .= "Content-Disposition: attachment; filename=\"{$encodedName}\"\r\n\r\n";
            $message .= "{$attachment['content']}\r\n";
        }

        $message .= "--{$this->boundary}--\r\n";

        return $message;
    }

    public function __destruct()
    {
        unset($this->email, $this->subject, $this->body, $this->headers, $this->params, $this->attachments, $this->boundary);
    }
}
