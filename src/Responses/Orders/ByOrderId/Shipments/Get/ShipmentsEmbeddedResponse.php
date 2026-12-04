<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\ByOrderId\Shipments\Get;

final class ShipmentsEmbeddedResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Orders\ByOrderId\Shipments\Get\Embedded\EmbeddedShipmentsCollection $shipments;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shipments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->shipments = new \MollieSDK\Collections\Orders\ByOrderId\Shipments\Get\Embedded\EmbeddedShipmentsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Shipment2::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
