<?php

declare(strict_types=1);

namespace MollieSDK\Customers\ByCustomerId\Subscriptions\BySubscriptionId;

final class Payments extends \MollieSDK\MollieAPISDK
{
    /** GET /customers/{customerId}/subscriptions/{subscriptionId}/payments [operationId: listSubscriptionPayments] */
    /**
     * List subscription payments
     */
    public static function get(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\BySubscriptionId\Payments $identifier): \MollieSDK\DTOs\PaymentList
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Subscriptions\BySubscriptionId\Payments::class)->get($identifier);
    }
}
