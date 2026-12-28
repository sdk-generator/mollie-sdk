<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Captures;

use \MollieSDK\DTOs\Amount;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ?Amount $amount;

    public string $description;
}
