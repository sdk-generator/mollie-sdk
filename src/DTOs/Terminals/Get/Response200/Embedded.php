<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Terminals\Get\Response200;

use \MollieSDK\Collections\Terminals\Get\Response200\Embedded\Terminals;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public Terminals $terminals;
}
