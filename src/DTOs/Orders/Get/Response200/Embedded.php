<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\Get\Response200;

use \MollieSDK\Collections\ListOrdersResponse200EmbeddedOrders;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public ListOrdersResponse200EmbeddedOrders $orders;
}
