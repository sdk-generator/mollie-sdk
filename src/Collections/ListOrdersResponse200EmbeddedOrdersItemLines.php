<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\ListOrdersResponse200EmbeddedOrdersItemLinesItem;
use \TypedArray\TypedCollection;

final class ListOrdersResponse200EmbeddedOrdersItemLines extends TypedCollection
{
    protected ListOrdersResponse200EmbeddedOrdersItemLinesItem $type;
}
