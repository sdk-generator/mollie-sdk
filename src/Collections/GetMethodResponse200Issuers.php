<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Issuer;
use \TypedArray\TypedCollection;

final class GetMethodResponse200Issuers extends TypedCollection
{
    protected Issuer $type;
}
