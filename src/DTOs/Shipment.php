<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\ShipmentLines;
use \SDKRuntime\Models\DTO;

final class Shipment extends DTO
{
    public Link13 $_links;

    public string $createdAt;

    public string $id;

    public ShipmentLines $lines;

    public string $orderId;

    public string $resource;

    public Tracking $tracking;
}
