<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Orders\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class CreateOrderBodyLines extends TypedCollection
{
    protected Item $type;
}
