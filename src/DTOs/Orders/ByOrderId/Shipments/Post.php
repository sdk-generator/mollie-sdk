<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Shipments;

use \MollieSDK\Collections\CreateShipmentBodyLines;
use \MollieSDK\DTOs\Tracking;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public CreateShipmentBodyLines $lines;

    public Tracking $tracking;
}
