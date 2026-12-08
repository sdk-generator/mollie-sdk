<?php

declare(strict_types=1);

namespace MollieSDK\Orders\ByOrderId;

final class Payments extends \MollieSDK\MollieAPISDK
{
    /** POST /orders/{orderId}/payments [operationId: createOrderPayment] */
    /**
     * Create order payment
     */
    public static function post(string $orderId, \MollieSDK\DTOs\Orders\ByOrderId\Payments\Post $body): \MollieSDK\Responses\Orders\ByOrderId\Payments\Post
    {
        return self::client()->resource(\MollieSDK\Resources\Orders\ByOrderId\Payments::class)->post($orderId, $body);
    }
}
