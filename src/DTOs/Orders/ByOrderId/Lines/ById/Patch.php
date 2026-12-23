<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Lines\ById;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public mixed $discountAmount;

    public string $name;

    public string $quantity;

    public string $sku;

    public mixed $totalAmount;

    public mixed $unitPrice;

    public mixed $vatAmount;

    public string $vatRate;
}
