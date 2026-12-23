<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\ListTerminalsResponse200EmbeddedTerminalsItem;
use \TypedArray\TypedCollection;

final class ListTerminalsResponse200EmbeddedTerminals extends TypedCollection
{
    protected ListTerminalsResponse200EmbeddedTerminalsItem $type;
}
