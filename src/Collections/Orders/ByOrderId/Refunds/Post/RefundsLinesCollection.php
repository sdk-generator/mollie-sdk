<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\ByOrderId\Refunds\Post;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\Requests\Orders\ByOrderId\Refunds\Post\RefundsLinesRequest> */
final class RefundsLinesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\Requests\Orders\ByOrderId\Refunds\Post\RefundsLinesRequest::class;
}
