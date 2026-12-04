<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Orders\Post;

final class OrdersLinesRequest extends \SDKGenerator\Runtime\DTO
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'category' => is_string($value) ? $this->category = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'quantity' => is_string($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            'vatRate' => is_string($value) ? $this->vatRate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
