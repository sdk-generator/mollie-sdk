<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Terminals\Get\Response200\Embedded\Terminals\Item;
use \TypedArray\TypedCollection;

final class ListTerminalsResponse200EmbeddedTerminals extends TypedCollection
{
    protected Item $type;
}
