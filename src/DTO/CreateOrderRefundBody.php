<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\CreateOrderRefundBodyLines;
use \SDKRuntime\Models\DTO;

final class CreateOrderRefundBody extends DTO
{
    public string $description;

    public CreateOrderRefundBodyLines $lines;

    public ?Metadata $metadata;
}
