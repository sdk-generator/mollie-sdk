<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\BySubscriptionId;

final class Payments extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'subscriptionId',
    ];

    public string $customerId;
    public string $subscriptionId;

    public function __construct(string $customerId, string $subscriptionId)
    {
        $this->customerId = $customerId;
        $this->subscriptionId = $subscriptionId;
        $this->validateLevel('request');
    }
}
