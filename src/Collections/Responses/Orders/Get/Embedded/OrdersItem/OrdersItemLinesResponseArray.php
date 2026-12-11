<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Responses\Orders\Get\Embedded\OrdersItem;

/** @extends \TypedArray\TypedArray<\MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\OrdersItemLinesResponse> */
final class OrdersItemLinesResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\OrdersItemLinesResponse::class;
}
