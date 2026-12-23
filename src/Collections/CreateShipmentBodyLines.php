<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\CreateShipmentBodyLinesItem;
use \TypedArray\TypedCollection;

final class CreateShipmentBodyLines extends TypedCollection
{
    protected CreateShipmentBodyLinesItem $type;
}
