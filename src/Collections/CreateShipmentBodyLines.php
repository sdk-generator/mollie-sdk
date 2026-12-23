<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class CreateShipmentBodyLines extends TypedCollection
{
    protected Item $type;
}
