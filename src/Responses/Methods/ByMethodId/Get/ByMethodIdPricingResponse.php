<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Methods\ByMethodId\Get;

final class ByMethodIdPricingResponse extends \SDKGenerator\Runtime\DTO
{
    public string $description;
    public \MollieSDK\DTOs\Amount $fixed;
    public string $variable;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'fixed' => $value instanceof \stdClass ? $this->fixed = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'variable' => is_string($value) ? $this->variable = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
