<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\ByOrderId\Shipments\Post;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post\ShipmentsLinesDTO> */
final class ShipmentsLinesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post\ShipmentsLinesDTO::class;
}
