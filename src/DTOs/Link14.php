<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Link14 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\SelfDTO $imageUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'imageUrl' => $value instanceof \stdClass ? $this->imageUrl = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
