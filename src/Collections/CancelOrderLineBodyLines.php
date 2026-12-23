<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Orders\ByOrderId\Lines\Delete\Lines\Item;
use \TypedArray\TypedCollection;

final class CancelOrderLineBodyLines extends TypedCollection
{
    protected Item $type;
}
