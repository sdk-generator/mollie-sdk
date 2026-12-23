<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\ListOrdersResponse200EmbeddedOrders;
use \SDKRuntime\Models\DTO;

final class ListOrdersResponse200Embedded extends DTO
{
    public ListOrdersResponse200EmbeddedOrders $orders;
}
