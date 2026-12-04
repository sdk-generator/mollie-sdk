<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class QrCode extends \SDKGenerator\Runtime\DTO
{
    public int $height;
    public string $src;
    public int $width;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'height' => is_int($value) ? $this->height = $value : parent::assignMember($name, $value),
            'src' => is_string($value) ? $this->src = $value : parent::assignMember($name, $value),
            'width' => is_int($value) ? $this->width = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
