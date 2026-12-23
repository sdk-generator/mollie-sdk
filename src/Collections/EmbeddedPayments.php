<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\EmbeddedPaymentsItem;
use \TypedArray\TypedCollection;

final class EmbeddedPayments extends TypedCollection
{
    protected EmbeddedPaymentsItem $type;
}
