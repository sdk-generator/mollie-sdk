<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Terminals\Get\Response200;

use \MollieSDK\Collections\ListTerminalsResponse200EmbeddedTerminals;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public ListTerminalsResponse200EmbeddedTerminals $terminals;
}
