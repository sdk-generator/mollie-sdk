<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Payment\Link> */
final class LinkArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Payment\Link::class;
}
