<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\Get\Embedded;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\Responses\Orders\Get\Embedded\EmbeddedOrdersResponse> */
final class EmbeddedOrdersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\Responses\Orders\Get\Embedded\EmbeddedOrdersResponse::class;
}
