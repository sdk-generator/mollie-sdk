<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Embedded7;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Subscription> */
final class SubscriptionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Subscription::class;
}
