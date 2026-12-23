<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateOrderLineBody extends DTO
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
