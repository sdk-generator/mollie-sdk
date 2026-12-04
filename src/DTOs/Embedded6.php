<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Embedded6 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Embedded6\PaymentLinksCollection $payment_links;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payment_links' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->payment_links = new \MollieSDK\Collections\Embedded6\PaymentLinksCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Payment\Link::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
