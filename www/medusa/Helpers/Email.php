<?php

namespace Medusa\Helpers;

final class Email
{
    private string $email;

    private array $fakeDomainList = [
        'fake.email',
    ];

    public function __construct(string $email)
    {
        $this->email = trim($email);

        $fakeDomainList = env('FAKE_EMAIL_DOMAIN_LIST');
        if (is_array($fakeDomainList)) {
            foreach ($fakeDomainList as $fakeDomain) {
                if (is_string($fakeDomain) && trim($fakeDomain) !== '') {
                    $this->fakeDomainList[] = trim($fakeDomain);
                }
            }
        }
    }

    public function get(): string
    {
        return $this->email;
    }

    public function isValid(): bool
    {
        if ($this->email === '') {
            return false;
        }

        return filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function isFake(): bool
    {
        if ($this->email === '') {
            return false;
        }

        $parts = explode('@', $this->email);
        $domain = strtolower(end($parts));

        foreach ($this->fakeDomainList as $fakeDomain) {
            if ($domain === strtolower($fakeDomain)) {
                return true;
            }
        }

        return false;
    }

    public function __destruct()
    {
        unset($this->email, $this->fakeDomainList);
    }
}
