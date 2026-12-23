<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Shipments\Get\Response200;

use \MollieSDK\Collections\ListShipmentsResponse200EmbeddedShipments;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public ListShipmentsResponse200EmbeddedShipments $shipments;
}
