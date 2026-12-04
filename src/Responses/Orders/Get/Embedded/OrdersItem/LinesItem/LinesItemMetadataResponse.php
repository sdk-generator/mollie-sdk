<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\LinesItem;

final class LinesItemMetadataResponse extends \SDKGenerator\Runtime\DTO
{
    public string $line_code;
    public string $orderLineItemId;
    public string $order_id;
    public int $order_line_id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'line_code' => is_string($value) ? $this->line_code = $value : parent::assignMember($name, $value),
            'orderLineItemId' => is_string($value) ? $this->orderLineItemId = $value : parent::assignMember($name, $value),
            'order_id' => is_string($value) ? $this->order_id = $value : parent::assignMember($name, $value),
            'order_line_id' => is_int($value) ? $this->order_line_id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
