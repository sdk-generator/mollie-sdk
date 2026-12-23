<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Methods\ByMethodId\Get\Response200\Pricing\Item;
use \TypedArray\TypedCollection;

final class GetMethodResponse200Pricing extends TypedCollection
{
    protected Item $type;
}
