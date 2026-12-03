<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Customers\ByCustomerId\Subscriptions\BySubscriptionId;

final class Payments extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/customers/{customerId}/subscriptions/{subscriptionId}/payments',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\PaymentList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List subscription payments
     */
    public function get(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\BySubscriptionId\Payments $identifier): \MollieSDK\DTOs\PaymentList
    {
        /** @var \MollieSDK\DTOs\PaymentList $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier);
        return $result;
    }
}
