<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\Get\Response200;

use \MollieSDK\Collections\ListCustomersResponse200EmbeddedCustomers;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public ListCustomersResponse200EmbeddedCustomers $customers;
}
