<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Metadata2 extends \SDKGenerator\Runtime\DTO
{
    public string $anotherProperty;
    public string $order_id;
    public string $someProperty;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anotherProperty' => is_string($value) ? $this->anotherProperty = $value : parent::assignMember($name, $value),
            'order_id' => is_string($value) ? $this->order_id = $value : parent::assignMember($name, $value),
            'someProperty' => is_string($value) ? $this->someProperty = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
