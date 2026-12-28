<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item\Lines\Item;

use \SDKRuntime\Models\DTO;

final class Metadata extends DTO
{
    public string $line_code;

    public string $orderLineItemId;

    public string $order_id;

    public int $order_line_id;
}
