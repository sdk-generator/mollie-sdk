<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\Get\Response200;

use \MollieSDK\Collections\Orders\Get\Response200\Embedded\Orders;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public Orders $orders;
}
