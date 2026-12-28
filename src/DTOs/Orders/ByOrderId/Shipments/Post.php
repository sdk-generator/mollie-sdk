<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Shipments;

use \MollieSDK\Collections\Orders\ByOrderId\Shipments\Post\Lines;
use \MollieSDK\DTOs\Tracking;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Lines $lines;

    public Tracking $tracking;
}
