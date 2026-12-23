<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item;
use \TypedArray\TypedCollection;

final class ListOrdersResponse200EmbeddedOrders extends TypedCollection
{
    protected Item $type;
}
