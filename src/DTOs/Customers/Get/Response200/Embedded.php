<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\Get\Response200;

use \MollieSDK\Collections\CustomerArray;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public CustomerArray $customers;
}
