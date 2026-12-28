<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\ChargebackArray;
use \SDKRuntime\Models\DTO;

final class Embedded5 extends DTO
{
    public ChargebackArray $chargebacks;
}
