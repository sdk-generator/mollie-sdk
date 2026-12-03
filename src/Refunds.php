<?php

declare(strict_types=1);

namespace MollieSDK;

final class Refunds extends \MollieSDK\MollieAPISDK
{
    /** GET /refunds [operationId: listRefunds] */
    /**
     * List refunds
     */
    public static function get(): \MollieSDK\DTOs\RefundList
    {
        return self::client()->resource(\MollieSDK\Resources\Refunds::class)->get();
    }
}
