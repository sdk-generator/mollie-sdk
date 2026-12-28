<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Refunds;

use \MollieSDK\DTOs\{Amount, Metadata};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ?Amount $amount;

    public string $description;

    public ?Metadata $metadata;
}
