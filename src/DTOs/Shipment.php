<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Shipment extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link13 $_links;
    public string $createdAt;
    public string $id;
    public \MollieSDK\Collections\Shipment\LinesCollection $lines;
    public string $orderId;
    public string $resource;
    public \MollieSDK\DTOs\Tracking $tracking;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link13($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'orderId' => is_string($value) ? $this->orderId = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'tracking' => $value instanceof \stdClass ? $this->tracking = new \MollieSDK\DTOs\Tracking($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
