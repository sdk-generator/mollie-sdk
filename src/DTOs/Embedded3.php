<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Embedded3 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Embedded3\RefundsCollection $refunds;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'refunds' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->refunds = new \MollieSDK\Collections\Embedded3\RefundsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Refund::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
