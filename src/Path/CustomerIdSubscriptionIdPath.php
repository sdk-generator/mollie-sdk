<?php
declare(strict_types=1);

namespace MollieSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CustomerIdSubscriptionIdPath extends UriParams
{
    #[Required]
    public string $customerId;

    #[Required]
    public string $subscriptionId;
}
