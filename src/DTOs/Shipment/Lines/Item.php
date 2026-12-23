<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Shipment\Lines;

use \MollieSDK\DTOs\Amount;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $createdAt;

    public ?Amount $discountAmount;

    public string $id;

    public bool $isCancelable;

    public mixed $metadata;

    public string $name;

    public string $orderId;

    public int $quantity;

    public string $resource;

    public mixed $sku;

    public string $status;

    public ?Amount $totalAmount;

    public string $type;

    public ?Amount $unitPrice;

    public ?Amount $vatAmount;

    public string $vatRate;
}
