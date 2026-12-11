<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Refund> */
final class RefundArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Refund::class;
}
