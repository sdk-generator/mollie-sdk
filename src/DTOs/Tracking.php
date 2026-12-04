<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Tracking extends \SDKGenerator\Runtime\DTO
{
    public string $carrier;
    public string $code;
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'carrier' => is_string($value) ? $this->carrier = $value : parent::assignMember($name, $value),
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
