<?php

declare(strict_types=1);

namespace MollieSDK\Collections\Responses\Terminals\Get\Embedded;

/** @extends \TypedArray\TypedArray<\MollieSDK\Responses\Terminals\Get\Embedded\EmbeddedTerminalsResponse> */
final class EmbeddedTerminalsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MollieSDK\Responses\Terminals\Get\Embedded\EmbeddedTerminalsResponse::class;
}
