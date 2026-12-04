<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Wallets\Applepay\Sessions;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public string $domain;
    public string $validationUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'domain' => is_string($value) ? $this->domain = $value : parent::assignMember($name, $value),
            'validationUrl' => is_string($value) ? $this->validationUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
