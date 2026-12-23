<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Shipments\ById;

use \MollieSDK\DTOs\Tracking;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public Tracking $tracking;
}
