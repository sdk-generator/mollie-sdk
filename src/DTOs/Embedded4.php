<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Embedded4 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Payment $payment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payment' => $value instanceof \stdClass ? $this->payment = new \MollieSDK\DTOs\Payment($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
