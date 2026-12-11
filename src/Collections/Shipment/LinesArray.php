<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Shipment;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Shipment\LinesDTO> */
final class LinesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Shipment\LinesDTO::class;
}
