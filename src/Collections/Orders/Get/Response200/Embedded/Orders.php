<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Orders\Get\Response200\Embedded;

use \MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item;
use \TypedArray\TypedCollection;

final class Orders extends TypedCollection
{
    protected Item $type;
}
