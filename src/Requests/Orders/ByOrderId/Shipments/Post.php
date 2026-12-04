<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Orders\ByOrderId\Shipments;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Orders\ByOrderId\Shipments\Post\ShipmentsLinesCollection $lines;
    public \MollieSDK\DTOs\Tracking $tracking;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tracking' => $value instanceof \stdClass ? $this->tracking = new \MollieSDK\DTOs\Tracking($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
