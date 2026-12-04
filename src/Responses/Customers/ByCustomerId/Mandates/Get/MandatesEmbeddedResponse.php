<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Customers\ByCustomerId\Mandates\Get;

final class MandatesEmbeddedResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Customers\ByCustomerId\Mandates\Get\Embedded\EmbeddedMandatesCollection $mandates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'mandates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->mandates = new \MollieSDK\Collections\Customers\ByCustomerId\Mandates\Get\Embedded\EmbeddedMandatesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Mandate::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
