<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Embedded\Payments\Item;
use \TypedArray\TypedCollection;

final class EmbeddedPayments extends TypedCollection
{
    protected Item $type;
}
