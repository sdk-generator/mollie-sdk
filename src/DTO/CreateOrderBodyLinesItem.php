<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateOrderBodyLinesItem extends DTO
{
    public string $category;

    public mixed $discountAmount;

    public string $name;

    public string $quantity;

    public mixed $totalAmount;

    public string $type;

    public mixed $unitPrice;

    public mixed $vatAmount;

    public string $vatRate;
}
