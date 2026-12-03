<?php

declare(strict_types=1);

namespace MollieSDK;

final class Subscriptions extends \MollieSDK\MollieAPISDK
{
    /** GET /subscriptions [operationId: listAllSubscription] */
    /**
     * List all subscription
     */
    public static function get(): \MollieSDK\DTOs\SubscriptionList
    {
        return self::client()->resource(\MollieSDK\Resources\Subscriptions::class)->get();
    }
}
