<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\Line;
use \TypedArray\TypedCollection;

final class GetOrderResponse200Lines extends TypedCollection
{
    protected Line $type;
}
