<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Embedded\Payments;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public Payments $payments;
}
