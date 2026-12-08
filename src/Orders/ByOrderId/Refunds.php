<?php

declare(strict_types=1);

namespace MollieSDK\Orders\ByOrderId;

final class Refunds extends \MollieSDK\MollieAPISDK
{
    /** POST /orders/{orderId}/refunds [operationId: createOrderRefund] */
    /**
     * Create order refund
     */
    public static function post(string $orderId, \MollieSDK\DTOs\Orders\ByOrderId\Refunds\Post $body): \MollieSDK\Responses\Orders\ByOrderId\Refunds\Post
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Refunds::class)->post($orderId, $body);
    }
}
