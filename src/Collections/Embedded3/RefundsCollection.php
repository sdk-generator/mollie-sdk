<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Embedded3;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Refund> */
final class RefundsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Refund::class;
}
