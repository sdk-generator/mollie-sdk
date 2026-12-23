<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\Shipment2;
use \TypedArray\TypedCollection;

final class ListShipmentsResponse200EmbeddedShipments extends TypedCollection
{
    protected Shipment2 $type;
}
