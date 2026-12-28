<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Embedded;

use \MollieSDK\DTOs\Embedded\Payments\Item;
use \TypedArray\TypedCollection;

final class Payments extends TypedCollection
{
    protected Item $type;
}
