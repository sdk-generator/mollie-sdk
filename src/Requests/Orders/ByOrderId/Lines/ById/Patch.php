<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Orders\ByOrderId\Lines\ById;

final class Patch extends \SDKGenerator\Runtime\DTO
{
    public mixed $discountAmount;
    public string $name;
    public string $quantity;
    public string $sku;
    public mixed $totalAmount;
    public mixed $unitPrice;
    public mixed $vatAmount;
    public string $vatRate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'quantity' => is_string($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'vatRate' => is_string($value) ? $this->vatRate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
