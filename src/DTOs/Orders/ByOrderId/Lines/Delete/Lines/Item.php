<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Lines\Delete\Lines;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $id;

    public mixed $quantity;
}
