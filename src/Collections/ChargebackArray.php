<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Chargeback> */
final class ChargebackArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Chargeback::class;
}
