<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Embedded;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Embedded\PaymentsDTO> */
final class PaymentsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Embedded\PaymentsDTO::class;
}
