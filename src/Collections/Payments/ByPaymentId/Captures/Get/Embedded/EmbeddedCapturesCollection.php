<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Payments\ByPaymentId\Captures\Get\Embedded;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Capture> */
final class EmbeddedCapturesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Capture::class;
}
