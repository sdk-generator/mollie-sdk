<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Mandate> */
final class MandateArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Mandate::class;
}
