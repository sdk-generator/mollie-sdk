<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Embedded5;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Chargeback> */
final class ChargebacksCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Chargeback::class;
}
