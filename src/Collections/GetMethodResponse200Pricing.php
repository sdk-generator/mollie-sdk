<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\GetMethodResponse200PricingItem;
use \TypedArray\TypedCollection;

final class GetMethodResponse200Pricing extends TypedCollection
{
    protected GetMethodResponse200PricingItem $type;
}
