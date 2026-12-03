<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\BySubscriptionId;

final class Payments extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'subscriptionId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'customerId' => 'customerId',
            'subscriptionId' => 'subscriptionId',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $customerId;
    public string $subscriptionId;
}
