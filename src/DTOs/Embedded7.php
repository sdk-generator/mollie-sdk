<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Embedded7 extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Embedded7\SubscriptionsCollection $subscriptions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'subscriptions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subscriptions = new \MollieSDK\Collections\Embedded7\SubscriptionsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Subscription::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
