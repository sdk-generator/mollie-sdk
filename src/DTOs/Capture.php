<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Capture extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Capture\LinksDTO $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public string $createdAt;
    public string $id;
    public string $mode;
    public string $paymentId;
    public string $resource;
    public \MollieSDK\DTOs\Amount $settlementAmount;
    public string $shipmentId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'paymentId' => is_string($value) ? $this->paymentId = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'settlementAmount' => $value instanceof \stdClass ? $this->settlementAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'shipmentId' => is_string($value) ? $this->shipmentId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
