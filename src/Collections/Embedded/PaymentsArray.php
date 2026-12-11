<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Embedded;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Embedded\PaymentsDTO> */
final class PaymentsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Embedded\PaymentsDTO::class;
}
