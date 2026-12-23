<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Orders\ByOrderId\Refunds\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class CreateOrderRefundBodyLines extends TypedCollection
{
    protected Item $type;
}
