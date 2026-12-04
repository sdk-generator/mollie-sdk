<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Embedded\PaymentsItem;

final class LinksDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array PROPERTY_MAP = [
        'self' => 'self_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'self_' => 'self',
    ];

    public \MollieSDK\DTOs\SelfDTO $changePaymentState;
    public \MollieSDK\DTOs\SelfDTO $checkout;
    public \MollieSDK\DTOs\SelfDTO $customer;
    public \MollieSDK\DTOs\SelfDTO $dashboard;
    public \MollieSDK\DTOs\SelfDTO $mandate;
    public \MollieSDK\DTOs\SelfDTO $order;
    public \MollieSDK\DTOs\SelfDTO $refunds;
    public \MollieSDK\DTOs\SelfDTO $self_;
    public \MollieSDK\DTOs\SelfDTO $subscription;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'changePaymentState' => $value instanceof \stdClass ? $this->changePaymentState = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'checkout' => $value instanceof \stdClass ? $this->checkout = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'customer' => $value instanceof \stdClass ? $this->customer = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'dashboard' => $value instanceof \stdClass ? $this->dashboard = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'mandate' => $value instanceof \stdClass ? $this->mandate = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'order' => $value instanceof \stdClass ? $this->order = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'refunds' => $value instanceof \stdClass ? $this->refunds = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self_ = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'subscription' => $value instanceof \stdClass ? $this->subscription = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
