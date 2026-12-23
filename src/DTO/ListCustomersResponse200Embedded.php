<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\ListCustomersResponse200EmbeddedCustomers;
use \SDKRuntime\Models\DTO;

final class ListCustomersResponse200Embedded extends DTO
{
    public ListCustomersResponse200EmbeddedCustomers $customers;
}
