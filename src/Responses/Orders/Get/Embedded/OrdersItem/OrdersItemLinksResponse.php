<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get\Embedded\OrdersItem;

final class OrdersItemLinksResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\SelfDTO $checkout;
    public \MollieSDK\DTOs\SelfDTO $dashboard;
    public \MollieSDK\DTOs\SelfDTO $self;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'checkout' => $value instanceof \stdClass ? $this->checkout = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'dashboard' => $value instanceof \stdClass ? $this->dashboard = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
