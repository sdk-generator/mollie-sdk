<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Terminals\Get\Response200\Embedded;

use \MollieSDK\DTOs\Terminals\Get\Response200\Embedded\Terminals\Item;
use \TypedArray\TypedCollection;

final class Terminals extends TypedCollection
{
    protected Item $type;
}
