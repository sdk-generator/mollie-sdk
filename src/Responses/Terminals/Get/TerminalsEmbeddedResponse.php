<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Terminals\Get;

final class TerminalsEmbeddedResponse extends \Dmorenof\SdkRuntime\DTO
{
    public \MollieSDK\Collections\Terminals\Get\Embedded\EmbeddedTerminalsCollection $terminals;
}
