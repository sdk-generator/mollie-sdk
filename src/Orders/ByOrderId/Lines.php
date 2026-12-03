<?php

declare(strict_types=1);

namespace MollieSDK\Orders\ByOrderId;

final class Lines extends \MollieSDK\MollieAPISDK
{
    /** DELETE /orders/{orderId}/lines [operationId: cancelOrderLine] */
    /**
     * Cancel order line
     */
    public static function delete(string $orderId, \MollieSDK\Requests\Orders\ByOrderId\Lines\Delete $payload): void
    {
        self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Lines::class)->delete($orderId, $payload);
    }

    /** PATCH /orders/{orderId}/lines/{id} [operationId: updateOrderLine] */
    /**
     * Update order line
     */
    public static function patchById(\MollieSDK\PathParams\Orders\ByOrderId\Lines\ById $identifier, \MollieSDK\Requests\Orders\ByOrderId\Lines\ById\Patch $payload): \MollieSDK\DTOs\Order
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Lines::class)->patchById($identifier, $payload);
    }
}
