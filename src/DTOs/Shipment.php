<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Shipment\Lines;
use \SDKRuntime\Models\DTO;

final class Shipment extends DTO
{
    public Link13 $_links;

    public string $createdAt;

    public string $id;

    public Lines $lines;

    public string $orderId;

    public string $resource;

    public Tracking $tracking;
}
