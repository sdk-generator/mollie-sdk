<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\CreateOrderBodyLinesItem;
use \TypedArray\TypedCollection;

final class CreateOrderBodyLines extends TypedCollection
{
    protected CreateOrderBodyLinesItem $type;
}
