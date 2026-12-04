<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Orders\ByOrderId\Payments;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public string $method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
