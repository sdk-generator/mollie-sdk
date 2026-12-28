<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Mandates\Get\Response200;

use \MollieSDK\Collections\MandateArray;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public MandateArray $mandates;
}
