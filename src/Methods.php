<?php

declare(strict_types=1);

namespace MollieSDK;

final class Methods extends \MollieSDK\MollieAPISDK
{
    /** GET /methods [operationId: listPaymentMethods] */
    /**
     * List payment methods
     */
    public static function get(?\MollieSDK\GetParams\Methods $params = null): \MollieSDK\DTOs\MethodList
    {
        return self::client()->resource(\MollieSDK\Resources\Methods::class)->get($params);
    }

    /** GET /methods/{methodId} [operationId: getMethod] */
    /**
     * Get method
     */
    public static function getByMethodId(string $methodId): \MollieSDK\Responses\Methods\ByMethodId\Get
    {
        return self::client()->resource(\MollieSDK\Resources\Methods::class)->getByMethodId($methodId);
    }
}
