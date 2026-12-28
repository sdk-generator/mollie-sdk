<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Refunds;

use \MollieSDK\Collections\Orders\ByOrderId\Refunds\Post\Lines;
use \MollieSDK\DTOs\Metadata;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $description;

    public Lines $lines;

    public ?Metadata $metadata;
}
