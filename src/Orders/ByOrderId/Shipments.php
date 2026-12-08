<?php

declare(strict_types=1);

namespace MollieSDK\Orders\ByOrderId;

final class Shipments extends \MollieSDK\MollieAPISDK
{
    /** GET /orders/{orderId}/shipments [operationId: listShipments] */
    /**
     * List shipments
     */
    public static function get(string $orderId): \MollieSDK\Responses\Orders\ByOrderId\Shipments\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Shipments::class)->get($orderId);
    }

    /** POST /orders/{orderId}/shipments [operationId: createShipment] */
    /**
     * Create shipment
     */
    public static function post(string $orderId, \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post $body): \MollieSDK\DTOs\Shipment
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Shipments::class)->post($orderId, $body);
    }

    /** GET /orders/{orderId}/shipments/{id} [operationId: getShipment] */
    /**
     * Get shipment
     */
    public static function getById(\MollieSDK\PathParams\Orders\ByOrderId\Shipments\ById $identifier): \MollieSDK\DTOs\Shipment2
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Shipments::class)->getById($identifier);
    }

    /** PATCH /orders/{orderId}/shipments/{id} [operationId: updateShipment] */
    /**
     * Update shipment
     */
    public static function patchById(\MollieSDK\PathParams\Orders\ByOrderId\Shipments\ById $identifier, \MollieSDK\DTOs\Orders\ByOrderId\Shipments\ById\Patch $body): \MollieSDK\DTOs\Shipment
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Shipments::class)->patchById($identifier, $body);
    }
}
