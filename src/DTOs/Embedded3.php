<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Embedded3Refunds;
use \SDKRuntime\Models\DTO;

final class Embedded3 extends DTO
{
    public Embedded3Refunds $refunds;
}
