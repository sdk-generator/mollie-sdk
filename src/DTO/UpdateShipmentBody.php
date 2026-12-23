<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateShipmentBody extends DTO
{
    public Tracking $tracking;
}
