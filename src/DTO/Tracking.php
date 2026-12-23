<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Tracking extends DTO
{
    public string $carrier;

    public string $code;

    public string $url;
}
