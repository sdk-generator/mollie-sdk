<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Embedded2;

/** @extends \TypedArray\TypedArray<\MollieSDK\DTOs\Embedded2\MethodsDTO> */
final class MethodsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\DTOs\Embedded2\MethodsDTO::class;
}
