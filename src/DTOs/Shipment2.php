<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Line2Array;
use \SDKRuntime\Models\DTO;

final class Shipment2 extends DTO
{
    public Link13 $_links;

    public string $createdAt;

    public string $id;

    public Line2Array $lines;

    public string $orderId;

    public string $resource;
}
