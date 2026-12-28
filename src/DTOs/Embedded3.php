<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\RefundArray;
use \SDKRuntime\Models\DTO;

final class Embedded3 extends DTO
{
    public RefundArray $refunds;
}
