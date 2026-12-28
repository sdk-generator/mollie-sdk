<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Subscription;
use \TypedArray\TypedCollection;

final class SubscriptionArray extends TypedCollection
{
    protected Subscription $type;
}
