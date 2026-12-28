<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item\Lines;

use \MollieSDK\DTOs\Amount;
use \MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item\Lines\Item\{Links, Metadata};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Links $_links;

    public ?Amount $amountCanceled;

    public ?Amount $amountRefunded;

    public ?Amount $amountShipped;

    public int $cancelableQuantity;

    public string $createdAt;

    public ?Amount $discountAmount;

    public string $id;

    public bool $isCancelable;

    public ?Metadata $metadata;

    public string $name;

    public string $orderId;

    public int $quantity;

    public int $quantityCanceled;

    public int $quantityRefunded;

    public int $quantityShipped;

    public int $refundableQuantity;

    public string $resource;

    public int $shippableQuantity;

    public ?string $sku;

    public string $status;

    public ?Amount $totalAmount;

    public string $type;

    public ?Amount $unitPrice;

    public ?Amount $vatAmount;

    public string $vatRate;
}
