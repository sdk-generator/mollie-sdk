<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Shipment;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Shipment\LinesDTO> */
final class LinesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Shipment\LinesDTO::class;
}
