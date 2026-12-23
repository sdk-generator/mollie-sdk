<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\ShipmentLinesItem;
use \TypedArray\TypedCollection;

final class ShipmentLines extends TypedCollection
{
    protected ShipmentLinesItem $type;
}
