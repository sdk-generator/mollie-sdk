<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Line2;
use \TypedArray\TypedCollection;

final class Shipment2Lines extends TypedCollection
{
    protected Line2 $type;
}
