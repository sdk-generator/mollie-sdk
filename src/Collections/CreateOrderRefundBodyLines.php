<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\CreateOrderRefundBodyLinesItem;
use \TypedArray\TypedCollection;

final class CreateOrderRefundBodyLines extends TypedCollection
{
    protected CreateOrderRefundBodyLinesItem $type;
}
