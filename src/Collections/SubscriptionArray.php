<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Subscription> */
final class SubscriptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Subscription::class;
}
