<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Customers\Get;

final class CustomersEmbeddedResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\CustomerArray $customers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customers = new \MollieSDK\Collections\CustomerArray(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Customer::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
