<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\ListShipmentsResponse200EmbeddedShipments;
use \SDKRuntime\Models\DTO;

final class ListShipmentsResponse200Embedded extends DTO
{
    public ListShipmentsResponse200EmbeddedShipments $shipments;
}
