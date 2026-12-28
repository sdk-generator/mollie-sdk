<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Line2 extends DTO
{
    public Link14 $_links;

    public string $createdAt;

    public string $id;

    public bool $isCancelable;

    public Metadata3 $metadata;

    public string $name;

    public string $orderId;

    public int $quantity;

    public string $resource;

    public string $sku;

    public string $status;

    public ?Amount $totalAmount;

    public string $type;

    public ?Amount $unitPrice;

    public ?Amount $vatAmount;

    public string $vatRate;
}
