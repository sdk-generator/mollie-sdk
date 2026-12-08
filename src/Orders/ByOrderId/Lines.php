<?php

declare(strict_types=1);

namespace MollieSDK\Orders\ByOrderId;

final class Lines extends \MollieSDK\MollieAPISDK
{
    /** DELETE /orders/{orderId}/lines [operationId: cancelOrderLine] */
    /**
     * Cancel order line
     */
    public static function delete(string $orderId, \MollieSDK\DTOs\Orders\ByOrderId\Lines\Delete $body): void
    {
        self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Lines::class)->delete($orderId, $body);
    }

    /** PATCH /orders/{orderId}/lines/{id} [operationId: updateOrderLine] */
    /**
     * Update order line
     */
    public static function patchById(\MollieSDK\PathParams\Orders\ByOrderId\Lines\ById $identifier, \MollieSDK\DTOs\Orders\ByOrderId\Lines\ById\Patch $body): \MollieSDK\DTOs\Order
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Lines::class)->patchById($identifier, $body);
    }
}
