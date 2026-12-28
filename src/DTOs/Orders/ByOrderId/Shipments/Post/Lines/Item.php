<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post\Lines;

use \MollieSDK\DTOs\Amount;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ?Amount $amount;

    public string $id;

    public int $quantity;
}
