<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Image extends \SDKGenerator\Runtime\DTO
{
    public string $size1x;
    public string $size2x;
    public string $svg;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'size1x' => is_string($value) ? $this->size1x = $value : parent::assignMember($name, $value),
            'size2x' => is_string($value) ? $this->size2x = $value : parent::assignMember($name, $value),
            'svg' => is_string($value) ? $this->svg = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
