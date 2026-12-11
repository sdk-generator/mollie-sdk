<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Capture;

final class LinksDTO extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\SelfDTO $documentation;
    public \MollieSDK\DTOs\SelfDTO $payment;
    public \MollieSDK\DTOs\SelfDTO $self;
    public \MollieSDK\DTOs\SelfDTO $shipment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'documentation' => $value instanceof \stdClass ? $this->documentation = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'payment' => $value instanceof \stdClass ? $this->payment = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'self' => $value instanceof \stdClass ? $this->self = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            'shipment' => $value instanceof \stdClass ? $this->shipment = new \MollieSDK\DTOs\SelfDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
