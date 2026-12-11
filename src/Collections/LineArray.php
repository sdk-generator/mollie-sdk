<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Line> */
final class LineArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Line::class;
}
