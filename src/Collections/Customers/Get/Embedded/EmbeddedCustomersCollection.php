<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Customers\Get\Embedded;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Customer> */
final class EmbeddedCustomersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Customer::class;
}
