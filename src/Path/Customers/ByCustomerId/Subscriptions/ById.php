<?php
declare(strict_types=1);

namespace MollieSDK\Path\Customers\ByCustomerId\Subscriptions;

use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    public string $customerId;

    public string $id;
}
