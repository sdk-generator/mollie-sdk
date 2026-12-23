<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\CancelOrderLineBodyLinesItem;
use \TypedArray\TypedCollection;

final class CancelOrderLineBodyLines extends TypedCollection
{
    protected CancelOrderLineBodyLinesItem $type;
}
