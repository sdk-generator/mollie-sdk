<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Embedded5 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\ChargebackArray $chargebacks;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'chargebacks' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->chargebacks = new \MollieSDK\Collections\ChargebackArray(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Chargeback::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
