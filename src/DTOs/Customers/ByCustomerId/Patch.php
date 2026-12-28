<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public string $email;
}
