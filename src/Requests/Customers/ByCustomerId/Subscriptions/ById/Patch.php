<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Customers\ByCustomerId\Subscriptions\ById;

final class Patch extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Amount $amount;
    public string $description;
    public string $interval;
    public string $times;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'interval' => is_string($value) ? $this->interval = $value : parent::assignMember($name, $value),
            'times' => is_string($value) ? $this->times = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
