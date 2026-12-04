<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Line2 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link14 $_links;
    public string $createdAt;
    public string $id;
    public bool $isCancelable;
    public \MollieSDK\DTOs\Metadata3 $metadata;
    public string $name;
    public string $orderId;
    public int $quantity;
    public string $resource;
    public string $sku;
    public string $status;
    public \MollieSDK\DTOs\Amount $totalAmount;
    public string $type;
    public \MollieSDK\DTOs\Amount $unitPrice;
    public \MollieSDK\DTOs\Amount $vatAmount;
    public string $vatRate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link14($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isCancelable' => is_bool($value) ? $this->isCancelable = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \MollieSDK\DTOs\Metadata3($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'orderId' => is_string($value) ? $this->orderId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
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
