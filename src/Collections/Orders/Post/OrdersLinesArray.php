<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\Post;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Orders\Post\OrdersLinesDTO> */
final class OrdersLinesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Orders\Post\OrdersLinesDTO::class;
}
