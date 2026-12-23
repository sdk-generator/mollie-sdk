<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Embedded5Chargebacks;
use \SDKRuntime\Models\DTO;

final class Embedded5 extends DTO
{
    public Embedded5Chargebacks $chargebacks;
}
