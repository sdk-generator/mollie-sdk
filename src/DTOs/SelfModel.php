<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SelfModel extends DTO
{
    public string $href;

    public string $type;
}
