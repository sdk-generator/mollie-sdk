<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Terminals\Get;

final class TerminalsEmbeddedResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Responses\Terminals\Get\Embedded\EmbeddedTerminalsResponseArray $terminals;
}
