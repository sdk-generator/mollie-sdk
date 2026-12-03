<?php

declare(strict_types=1);

namespace MollieSDK;

final class Payments extends \MollieSDK\MollieAPISDK
{
    /** GET /payments [operationId: listPayments] */
    /**
     * List payments
     */
    public static function get(): \MollieSDK\DTOs\PaymentList
    {
        return self::client()->resource(\MollieSDK\Resources\Payments::class)->get();
    }

    /** POST /payments [operationId: createPayment] */
    /**
     * Create payment
     */
    public static function post(\MollieSDK\Requests\Payments\Post $payload): \MollieSDK\Responses\Payments\Post
    {
        return self::client()->resource(\MollieSDK\Resources\Payments::class)->post($payload);
    }

    /** DELETE /payments/{paymentId} [operationId: cancelPayment] */
    /**
     * Cancel payment
     */
    public static function deleteByPaymentId(string $paymentId): void
    {
        self::client()->resource(\MollieSDK\Resources\Payments::class)->deleteByPaymentId($paymentId);
    }

    /** GET /payments/{paymentId} [operationId: getPayment] */
    /**
     * Get payment
     */
    public static function getByPaymentId(string $paymentId): \MollieSDK\Responses\Payments\ByPaymentId\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Payments::class)->getByPaymentId($paymentId);
    }

    /** PATCH /payments/{paymentId} [operationId: updatePayment] */
    /**
     * Update payment
     */
    public static function patchByPaymentId(string $paymentId, \MollieSDK\Requests\Payments\ByPaymentId\Patch $payload): \MollieSDK\Responses\Payments\ByPaymentId\Patch
    {
        return self::client()->resource(\MollieSDK\Resources\Payments::class)->patchByPaymentId($paymentId, $payload);
    }
}
