<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\Line;
use \TypedArray\TypedCollection;

final class OrderLines extends TypedCollection
{
    protected Line $type;
}
