<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class SelfDTO extends \SDKGenerator\Runtime\DTO
{
    public string $href;
    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'href' => is_string($value) ? $this->href = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
