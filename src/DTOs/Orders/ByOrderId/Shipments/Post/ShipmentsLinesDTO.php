<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post;

final class ShipmentsLinesDTO extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Amount $amount;
    public string $id;
    public int $quantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
