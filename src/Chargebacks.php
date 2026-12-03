<?php

declare(strict_types=1);

namespace MollieSDK;

final class Chargebacks extends \MollieSDK\MollieAPISDK
{
    /** GET /chargebacks [operationId: listChargebacks] */
    /**
     * List chargebacks
     */
    public static function get(): \MollieSDK\DTOs\ChargebackList
    {
        return self::client()->resource(\MollieSDK\Resources\Chargebacks::class)->get();
    }
}
