<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get\Embedded\OrdersItem;

final class OrdersItemLinesResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\LinesItem\LinesItemLinksResponse $_links;
    public \MollieSDK\DTOs\Amount $amountCanceled;
    public \MollieSDK\DTOs\Amount $amountRefunded;
    public \MollieSDK\DTOs\Amount $amountShipped;
    public int $cancelableQuantity;
    public string $createdAt;
    public \MollieSDK\DTOs\Amount $discountAmount;
    public string $id;
    public bool $isCancelable;
    public ?\MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\LinesItem\LinesItemMetadataResponse $metadata;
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
    public \MollieSDK\DTOs\Amount $totalAmount;
    public string $type;
    public \MollieSDK\DTOs\Amount $unitPrice;
    public \MollieSDK\DTOs\Amount $vatAmount;
    public string $vatRate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amountCanceled' => $value instanceof \stdClass ? $this->amountCanceled = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountRefunded' => $value instanceof \stdClass ? $this->amountRefunded = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountShipped' => $value instanceof \stdClass ? $this->amountShipped = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'cancelableQuantity' => is_int($value) ? $this->cancelableQuantity = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'discountAmount' => $value instanceof \stdClass ? $this->discountAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isCancelable' => is_bool($value) ? $this->isCancelable = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'orderId' => is_string($value) ? $this->orderId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'quantityCanceled' => is_int($value) ? $this->quantityCanceled = $value : parent::assignMember($name, $value),
            'quantityRefunded' => is_int($value) ? $this->quantityRefunded = $value : parent::assignMember($name, $value),
            'quantityShipped' => is_int($value) ? $this->quantityShipped = $value : parent::assignMember($name, $value),
            'refundableQuantity' => is_int($value) ? $this->refundableQuantity = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'shippableQuantity' => is_int($value) ? $this->shippableQuantity = $value : parent::assignMember($name, $value),
            'sku' => $value === null || is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'totalAmount' => $value instanceof \stdClass ? $this->totalAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            'unitPrice' => $value instanceof \stdClass ? $this->unitPrice = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'vatAmount' => $value instanceof \stdClass ? $this->vatAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'vatRate' => is_string($value) ? $this->vatRate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
