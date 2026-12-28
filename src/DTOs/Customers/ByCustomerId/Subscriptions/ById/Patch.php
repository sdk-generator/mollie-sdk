<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions\ById;

use \MollieSDK\DTOs\Amount;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public ?Amount $amount;

    public string $description;

    public string $interval;

    public string $times;
}
