<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Refunds\Post\Lines;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $id;
}
