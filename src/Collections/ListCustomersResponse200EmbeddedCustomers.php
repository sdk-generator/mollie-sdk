<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Customer;
use \TypedArray\TypedCollection;

final class ListCustomersResponse200EmbeddedCustomers extends TypedCollection
{
    protected Customer $type;
}
