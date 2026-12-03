<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Metadata3 extends \Dmorenof\SdkRuntime\DTO
{
    public string $orderLineItemId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'orderLineItemId' => is_string($value) ? $this->orderLineItemId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
