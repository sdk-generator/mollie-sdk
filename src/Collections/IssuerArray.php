<?php

declare(strict_types=1);

namespace MollieSDK\Collections;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Issuer> */
final class IssuerArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Issuer::class;
}
