<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Capture> */
final class CaptureArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Capture::class;
}
