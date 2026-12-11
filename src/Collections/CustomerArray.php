<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Customer> */
final class CustomerArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Customer::class;
}
