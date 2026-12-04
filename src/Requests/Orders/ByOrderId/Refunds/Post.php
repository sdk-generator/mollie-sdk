<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Orders\ByOrderId\Refunds;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public string $description;
    public \MollieSDK\Collections\Orders\ByOrderId\Refunds\Post\RefundsLinesCollection $lines;
    public \MollieSDK\DTOs\Metadata $metadata;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \MollieSDK\DTOs\Metadata($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
