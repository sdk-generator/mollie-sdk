<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Orders\Get\Response200\Embedded\Orders\Item;

use \MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
