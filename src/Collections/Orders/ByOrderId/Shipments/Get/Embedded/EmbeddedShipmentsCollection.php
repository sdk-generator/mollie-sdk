<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Orders\ByOrderId\Shipments\Get\Embedded;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Shipment2> */
final class EmbeddedShipmentsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Shipment2::class;
}
