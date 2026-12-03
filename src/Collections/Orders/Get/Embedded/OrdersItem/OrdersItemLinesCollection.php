<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\Get\Embedded\OrdersItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\OrdersItemLinesResponse> */
final class OrdersItemLinesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\OrdersItemLinesResponse::class;
}
