<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListOrdersResponse200EmbeddedOrdersItemLinesItem extends DTO
{
    public ListOrdersResponse200EmbeddedOrdersItemLinesItemLinks $_links;

    public ?Amount $amountCanceled;

    public ?Amount $amountRefunded;

    public ?Amount $amountShipped;

    public int $cancelableQuantity;

    public string $createdAt;

    public ?Amount $discountAmount;

    public string $id;

    public bool $isCancelable;

    public ?ListOrdersResponse200EmbeddedOrdersItemLinesItemMetadata $metadata;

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
