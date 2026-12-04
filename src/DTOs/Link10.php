<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Link10 extends \SDKGenerator\Runtime\DTO
{
    protected const array PROPERTY_MAP = [
        'self' => 'self_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'self_' => 'self',
    ];

    public \MollieSDK\DTOs\SelfDTO $documentation;
    public \MollieSDK\DTOs\SelfDTO $paymentLink;
    public \MollieSDK\DTOs\SelfDTO $self_;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'documentation' => $value instanceof \stdClass ? $this->documentation = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'paymentLink' => $value instanceof \stdClass ? $this->paymentLink = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self_ = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
