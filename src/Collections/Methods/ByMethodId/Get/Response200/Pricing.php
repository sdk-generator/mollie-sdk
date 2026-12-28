<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Methods\ByMethodId\Get\Response200;

use \MollieSDK\DTOs\Methods\ByMethodId\Get\Response200\Pricing\Item;
use \TypedArray\TypedCollection;

final class Pricing extends TypedCollection
{
    protected Item $type;
}
