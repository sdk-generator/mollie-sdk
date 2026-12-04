<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Customers\ByCustomerId;

final class Patch extends \SDKGenerator\Runtime\DTO
{
    public string $email;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
