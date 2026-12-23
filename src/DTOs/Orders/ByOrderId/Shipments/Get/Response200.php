<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Shipments\Get;

use \MollieSDK\DTOs\Link8;
use \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Get\Response200\Embedded;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Embedded $_embedded;

    public Link8 $_links;

    public int $count;
}
