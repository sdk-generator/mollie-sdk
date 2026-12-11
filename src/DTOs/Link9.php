<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Link9 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\SelfDTO $changePaymentState;
    public \MollieSDK\DTOs\SelfDTO $chargebacks;
    public \MollieSDK\DTOs\SelfDTO $dashboard;
    public \MollieSDK\DTOs\SelfDTO $self;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'changePaymentState' => $value instanceof \stdClass ? $this->changePaymentState = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'chargebacks' => $value instanceof \stdClass ? $this->chargebacks = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'dashboard' => $value instanceof \stdClass ? $this->dashboard = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
