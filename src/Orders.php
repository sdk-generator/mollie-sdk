<?php

declare(strict_types=1);

namespace MollieSDK;

final class Orders extends \MollieSDK\MollieAPISDK
{
    /** GET /orders [operationId: listOrders] */
    /**
     * List orders
     */
    public static function get(): \MollieSDK\Responses\Orders\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Orders::class)->get();
    }

    /** POST /orders [operationId: createOrder] */
    /**
     * Create order
     */
    public static function post(\MollieSDK\Requests\Orders\Post $payload): \MollieSDK\DTOs\Order
    {
        return self::client()->resource(\MollieSDK\Resources\Orders::class)->post($payload);
    }

    /** DELETE /orders/{orderId} [operationId: cancelOrder] */
    /**
     * Cancel order
     */
    public static function deleteByOrderId(string $orderId): void
    {
        self::client()->resource(\MollieSDK\Resources\Orders::class)->deleteByOrderId($orderId);
    }

    /** GET /orders/{orderId} [operationId: getOrder] */
    /**
     * Get order
     */
    public static function getByOrderId(string $orderId): \MollieSDK\Responses\Orders\ByOrderId\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Orders::class)->getByOrderId($orderId);
    }

    /** PATCH /orders/{orderId} [operationId: updateOrder] */
    /**
     * Update order
     */
    public static function patchByOrderId(string $orderId, \MollieSDK\Requests\Orders\ByOrderId\Patch $payload): \MollieSDK\DTOs\Order
    {
        return self::client()->resource(\MollieSDK\Resources\Orders::class)->patchByOrderId($orderId, $payload);
    }
}
