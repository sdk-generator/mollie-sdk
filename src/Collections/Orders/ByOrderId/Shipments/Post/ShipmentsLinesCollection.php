<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\ByOrderId\Shipments\Post;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\Requests\Orders\ByOrderId\Shipments\Post\ShipmentsLinesRequest> */
final class ShipmentsLinesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\Requests\Orders\ByOrderId\Shipments\Post\ShipmentsLinesRequest::class;
}
