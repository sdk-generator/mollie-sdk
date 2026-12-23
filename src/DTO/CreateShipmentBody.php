<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\CreateShipmentBodyLines;
use \SDKRuntime\Models\DTO;

final class CreateShipmentBody extends DTO
{
    public CreateShipmentBodyLines $lines;

    public Tracking $tracking;
}
