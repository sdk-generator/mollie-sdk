<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Link17 extends \SDKGenerator\Runtime\DTO
{
    protected const array PROPERTY_MAP = [
        'self' => 'self_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'self_' => 'self',
    ];

    public \MollieSDK\DTOs\SelfDTO $customer;
    public \MollieSDK\DTOs\SelfDTO $documentation;
    public \MollieSDK\DTOs\SelfDTO $mandate;
    public \MollieSDK\DTOs\SelfDTO $payments;
    public \MollieSDK\DTOs\SelfDTO $profile;
    public \MollieSDK\DTOs\SelfDTO $self_;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customer' => $value instanceof \stdClass ? $this->customer = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'documentation' => $value instanceof \stdClass ? $this->documentation = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'mandate' => $value instanceof \stdClass ? $this->mandate = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'payments' => $value instanceof \stdClass ? $this->payments = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'profile' => $value instanceof \stdClass ? $this->profile = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self_ = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
