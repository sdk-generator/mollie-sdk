<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Chargeback;
use \TypedArray\TypedCollection;

final class ChargebackArray extends TypedCollection
{
    protected Chargeback $type;
}
