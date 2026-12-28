<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Amount extends DTO
{
    public string $currency;

    public string $value;
}
