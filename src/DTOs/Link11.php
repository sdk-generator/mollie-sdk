<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Link11 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\SelfDTO $paymentLink;
    public \MollieSDK\DTOs\SelfDTO $self;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'paymentLink' => $value instanceof \stdClass ? $this->paymentLink = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
