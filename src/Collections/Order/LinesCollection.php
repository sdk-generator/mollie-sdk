<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Order;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Line> */
final class LinesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Line::class;
}
