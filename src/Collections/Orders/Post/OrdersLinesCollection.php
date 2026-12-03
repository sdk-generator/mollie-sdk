<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\Post;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\Requests\Orders\Post\OrdersLinesRequest> */
final class OrdersLinesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\Requests\Orders\Post\OrdersLinesRequest::class;
}
