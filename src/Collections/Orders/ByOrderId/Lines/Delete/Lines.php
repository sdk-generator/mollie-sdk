<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Orders\ByOrderId\Lines\Delete;

use \MollieSDK\DTOs\Orders\ByOrderId\Lines\Delete\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
