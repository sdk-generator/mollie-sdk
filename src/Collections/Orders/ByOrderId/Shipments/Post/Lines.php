<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Orders\ByOrderId\Shipments\Post;

use \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
