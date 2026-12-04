<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Embedded2\MethodsItem;

final class PricingDTO extends \SDKGenerator\Runtime\DTO
{
    public string $description;
    public string $feeRegion;
    public \MollieSDK\DTOs\Amount $fixed;
    public string $variable;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'feeRegion' => is_string($value) ? $this->feeRegion = $value : parent::assignMember($name, $value),
            'fixed' => $value instanceof \stdClass ? $this->fixed = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'variable' => is_string($value) ? $this->variable = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
