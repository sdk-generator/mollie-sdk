<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Embedded6;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\MollieSDK\DTOs\Payment\Link> */
final class PaymentLinksCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Payment\Link::class;
}
