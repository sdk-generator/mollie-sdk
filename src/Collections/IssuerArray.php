<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Issuer;
use \TypedArray\TypedCollection;

final class IssuerArray extends TypedCollection
{
    protected Issuer $type;
}
