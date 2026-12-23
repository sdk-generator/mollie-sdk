<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Embedded2Methods;
use \SDKRuntime\Models\DTO;

final class Embedded2 extends DTO
{
    public Embedded2Methods $methods;
}
