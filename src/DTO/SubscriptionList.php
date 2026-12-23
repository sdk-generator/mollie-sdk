<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SubscriptionList extends DTO
{
    public Embedded7 $_embedded;

    public Link2 $_links;

    public int $count;
}
