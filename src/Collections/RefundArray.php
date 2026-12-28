<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Refund;
use \TypedArray\TypedCollection;

final class RefundArray extends TypedCollection
{
    protected Refund $type;
}
