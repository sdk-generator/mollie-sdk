<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Tracking extends DTO
{
    public string $carrier;

    public string $code;

    public string $url;
}
