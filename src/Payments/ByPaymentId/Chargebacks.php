<?php

declare(strict_types=1);

namespace MollieSDK\Payments\ByPaymentId;

final class Chargebacks extends \MollieSDK\MollieAPISDK
{
    /** GET /payments/{paymentId}/chargebacks [operationId: listPaymentChargebacks] */
    /**
     * List payment chargebacks
     */
    public static function get(string $paymentId): \MollieSDK\DTOs\ChargebackList
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Chargebacks::class)->get($paymentId);
    }

    /** GET /payments/{paymentId}/chargebacks/{id} [operationId: getPaymentChargeback] */
    /**
     * Get payment chargeback
     */
    public static function getById(\MollieSDK\PathParams\Payments\ByPaymentId\Chargebacks\ById $identifier): \MollieSDK\Responses\Payments\ByPaymentId\Chargebacks\ById\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Payments\ByPaymentId\Chargebacks::class)->getById($identifier);
    }
}
