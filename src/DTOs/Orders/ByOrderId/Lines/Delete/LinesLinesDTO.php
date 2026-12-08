<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Lines\Delete;

final class LinesLinesDTO extends \SDKGenerator\Runtime\DTO
{
    public string $id;
    public mixed $quantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
