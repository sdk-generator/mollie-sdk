<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Embedded2\Methods\Item;

use \MollieSDK\DTOs\Embedded2\Methods\Item\Pricing\Item;
use \TypedArray\TypedCollection;

final class Pricing extends TypedCollection
{
    protected Item $type;
}
