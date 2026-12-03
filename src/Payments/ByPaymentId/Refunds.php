<?php

declare(strict_types=1);

namespace MollieSDK\Payments\ByPaymentId;

final class Refunds extends \MollieSDK\MollieAPISDK
{
    /** GET /payments/{paymentId}/refunds [operationId: listPaymentRefunds] */
    /**
     * List payment refunds
     */
    public static function get(string $paymentId): \MollieSDK\DTOs\RefundList
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Refunds::class)->get($paymentId);
    }

    /** POST /payments/{paymentId}/refunds [operationId: createPaymentRefund] */
    /**
     * Create payment refund
     */
    public static function post(string $paymentId, \MollieSDK\Requests\Payments\ByPaymentId\Refunds\Post $payload): \MollieSDK\DTOs\Refund
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Refunds::class)->post($paymentId, $payload);
    }

    /** DELETE /payments/{paymentId}/refunds/{refundId} [operationId: cancelPaymentRefund] */
    /**
     * Cancel payment refund
     */
    public static function deleteByRefundId(\MollieSDK\PathParams\Payments\ByPaymentId\Refunds\ByRefundId $identifier): void
    {
        self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Refunds::class)->deleteByRefundId($identifier);
    }

    /** GET /payments/{paymentId}/refunds/{refundId} [operationId: getPaymentRefund] */
    /**
     * Get payment refund
     */
    public static function getByRefundId(\MollieSDK\PathParams\Payments\ByPaymentId\Refunds\ByRefundId $identifier): \MollieSDK\DTOs\Refund
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Refunds::class)->getByRefundId($identifier);
    }
}
