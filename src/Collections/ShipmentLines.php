<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Shipment\Lines\Item;
use \TypedArray\TypedCollection;

final class ShipmentLines extends TypedCollection
{
    protected Item $type;
}
