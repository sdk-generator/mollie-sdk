<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Shipment;

use \MollieSDK\DTOs\Shipment\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
