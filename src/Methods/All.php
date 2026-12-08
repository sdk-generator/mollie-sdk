<?php

declare(strict_types=1);

namespace MollieSDK\Methods;

final class All extends \MollieSDK\MollieAPISDK
{
    /** GET /methods/all [operationId: listAllPaymentMethods] */
    /**
     * List all payment methods
     */
    public static function get(?\MollieSDK\Params\Query\Methods\All\Get $query = null): \MollieSDK\DTOs\MethodList
    {
        return self::client()->resource(\MollieSDK\Resources\Methods\All::class)->get($query);
    }
}
