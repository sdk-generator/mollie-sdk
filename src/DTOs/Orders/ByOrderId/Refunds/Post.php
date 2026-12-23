<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Refunds;

use \MollieSDK\Collections\CreateOrderRefundBodyLines;
use \MollieSDK\DTOs\Metadata;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $description;

    public CreateOrderRefundBodyLines $lines;

    public ?Metadata $metadata;
}
