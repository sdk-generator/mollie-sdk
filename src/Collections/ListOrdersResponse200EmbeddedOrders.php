<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\ListOrdersResponse200EmbeddedOrdersItem;
use \TypedArray\TypedCollection;

final class ListOrdersResponse200EmbeddedOrders extends TypedCollection
{
    protected ListOrdersResponse200EmbeddedOrdersItem $type;
}
