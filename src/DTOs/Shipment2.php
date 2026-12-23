<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Shipment2Lines;
use \SDKRuntime\Models\DTO;

final class Shipment2 extends DTO
{
    public Link13 $_links;

    public string $createdAt;

    public string $id;

    public Shipment2Lines $lines;

    public string $orderId;

    public string $resource;
}
