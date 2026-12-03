<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Customers\ByCustomerId\Mandates\Get\Embedded;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Mandate> */
final class EmbeddedMandatesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Mandate::class;
}
