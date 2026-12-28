<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\PaymentLink;
use \TypedArray\TypedCollection;

final class PaymentLinkArray extends TypedCollection
{
    protected PaymentLink $type;
}
