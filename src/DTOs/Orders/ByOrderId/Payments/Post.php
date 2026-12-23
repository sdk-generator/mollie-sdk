<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Payments;

use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $method;
}
