<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Shipment;

final class LinesDTO extends \SDKGenerator\Runtime\DTO
{
    public string $createdAt;
    public \MollieSDK\DTOs\Amount $discountAmount;
    public string $id;
    public bool $isCancelable;
    public mixed $metadata;
    public string $name;
    public string $orderId;
    public int $quantity;
    public string $resource;
    public mixed $sku;
    public string $status;
    public \MollieSDK\DTOs\Amount $totalAmount;
    public string $type;
    public \MollieSDK\DTOs\Amount $unitPrice;
    public \MollieSDK\DTOs\Amount $vatAmount;
    public string $vatRate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'discountAmount' => $value instanceof \stdClass ? $this->discountAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isCancelable' => is_bool($value) ? $this->isCancelable = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'orderId' => is_string($value) ? $this->orderId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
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
