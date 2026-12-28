<?php
declare(strict_types=1);

namespace MollieSDK\Collections\Orders\Post;

use \MollieSDK\DTOs\Orders\Post\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
