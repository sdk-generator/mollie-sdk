<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class QrCode extends DTO
{
    public int $height;

    public string $src;

    public int $width;
}
