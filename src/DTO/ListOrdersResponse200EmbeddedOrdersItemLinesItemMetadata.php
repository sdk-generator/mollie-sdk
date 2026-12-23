<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListOrdersResponse200EmbeddedOrdersItemLinesItemMetadata extends DTO
{
    public string $line_code;

    public string $orderLineItemId;

    public string $order_id;

    public int $order_line_id;
}
