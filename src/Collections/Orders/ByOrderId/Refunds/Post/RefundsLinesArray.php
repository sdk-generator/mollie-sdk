<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\ByOrderId\Refunds\Post;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Orders\ByOrderId\Refunds\Post\RefundsLinesDTO> */
final class RefundsLinesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Orders\ByOrderId\Refunds\Post\RefundsLinesDTO::class;
}
