<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Responses\Orders\Get\Embedded;

/** @extends \TypedArray\TypedArray<\MollieSDK\Responses\Orders\Get\Embedded\EmbeddedOrdersResponse> */
final class EmbeddedOrdersResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\Responses\Orders\Get\Embedded\EmbeddedOrdersResponse::class;
}
