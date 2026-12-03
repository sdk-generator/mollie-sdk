<?php

declare(strict_types=1);

namespace MollieSDK\Customers\ByCustomerId;

final class Subscriptions extends \MollieSDK\MollieAPISDK
{
    /** GET /customers/{customerId}/subscriptions [operationId: listSubscription] */
    /**
     * List subscription
     */
    public static function get(string $customerId): \MollieSDK\DTOs\SubscriptionList
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Subscriptions::class)->get($customerId);
    }

    /** POST /customers/{customerId}/subscriptions [operationId: createSubscription] */
    /**
     * Create subscription
     */
    public static function post(string $customerId, \MollieSDK\Requests\Customers\ByCustomerId\Subscriptions\Post $payload): \MollieSDK\DTOs\Subscription
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Subscriptions::class)->post($customerId, $payload);
    }

    /** DELETE /customers/{customerId}/subscriptions/{id} [operationId: cancelSubscription] */
    /**
     * Cancel subscription
     */
    public static function deleteById(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\ById $identifier): \MollieSDK\Responses\Customers\ByCustomerId\Subscriptions\ById\Delete
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Subscriptions::class)->deleteById($identifier);
    }

    /** GET /customers/{customerId}/subscriptions/{id} [operationId: getSubscription] */
    /**
     * Get subscription
     */
    public static function getById(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\ById $identifier): \MollieSDK\DTOs\Subscription
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Subscriptions::class)->getById($identifier);
    }

    /** PATCH /customers/{customerId}/subscriptions/{id} [operationId: updateSubscription] */
    /**
     * Update subscription
     */
    public static function patchById(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\ById $identifier, \MollieSDK\Requests\Customers\ByCustomerId\Subscriptions\ById\Patch $payload): \MollieSDK\DTOs\Subscription
    {
        return self::client()->resource(\MollieSDK\Resources\Customers\ByCustomerId\Subscriptions::class)->patchById($identifier, $payload);
    }
}
