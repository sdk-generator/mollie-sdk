<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Link9 extends \SDKGenerator\Runtime\DTO
{
    protected const array PROPERTY_MAP = [
        'self' => 'self_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'self_' => 'self',
    ];

    public \MollieSDK\DTOs\SelfDTO $changePaymentState;
    public \MollieSDK\DTOs\SelfDTO $chargebacks;
    public \MollieSDK\DTOs\SelfDTO $dashboard;
    public \MollieSDK\DTOs\SelfDTO $self_;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'changePaymentState' => $value instanceof \stdClass ? $this->changePaymentState = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'chargebacks' => $value instanceof \stdClass ? $this->chargebacks = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'dashboard' => $value instanceof \stdClass ? $this->dashboard = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self_ = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
