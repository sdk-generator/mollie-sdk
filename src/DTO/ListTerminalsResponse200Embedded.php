<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\ListTerminalsResponse200EmbeddedTerminals;
use \SDKRuntime\Models\DTO;

final class ListTerminalsResponse200Embedded extends DTO
{
    public ListTerminalsResponse200EmbeddedTerminals $terminals;
}
