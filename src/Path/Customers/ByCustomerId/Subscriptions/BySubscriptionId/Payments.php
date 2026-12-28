<?php
declare(strict_types=1);

namespace MollieSDK\Path\Customers\ByCustomerId\Subscriptions\BySubscriptionId;

use \SDKRuntime\Request\UriParams;

final class Payments extends UriParams
{
    public string $customerId;

    public string $subscriptionId;
}
