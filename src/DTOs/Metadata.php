<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Metadata extends \SDKGenerator\Runtime\DTO
{
    public string $anotherProperty;
    public string $someProperty;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anotherProperty' => is_string($value) ? $this->anotherProperty = $value : parent::assignMember($name, $value),
            'someProperty' => is_string($value) ? $this->someProperty = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
