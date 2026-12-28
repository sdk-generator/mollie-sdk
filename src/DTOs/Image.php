<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    public string $size1x;

    public string $size2x;

    public string $svg;
}
