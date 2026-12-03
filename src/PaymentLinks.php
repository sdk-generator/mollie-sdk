<?php

declare(strict_types=1);

namespace MollieSDK;

final class PaymentLinks extends \MollieSDK\MollieAPISDK
{
    /** GET /payment-links [operationId: listPaymentLinks] */
    /**
     * List payment links
     */
    public static function get(): \MollieSDK\DTOs\Payment\LinkList
    {
        return self::client()->resource(\MollieSDK\Resources\PaymentLinks::class)->get();
    }

    /** POST /payment-links [operationId: createPaymentLink] */
    /**
     * Create payment link
     */
    public static function post(\MollieSDK\Requests\PaymentLinks\Post $payload): \MollieSDK\DTOs\Payment\Link
    {
        return self::client()->resource(\MollieSDK\Resources\PaymentLinks::class)->post($payload);
    }

    /** GET /payment-links/{id} [operationId: getPaymentLink] */
    /**
     * Get payment link
     */
    public static function getById(string $id): \MollieSDK\DTOs\Payment\Link
    {
        return self::client()->resource(\MollieSDK\Resources\PaymentLinks::class)->getById($id);
    }
}
