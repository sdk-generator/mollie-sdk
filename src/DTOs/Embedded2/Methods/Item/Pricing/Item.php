<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Embedded2\Methods\Item\Pricing;

use \MollieSDK\DTOs\Amount;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $description;

    public string $feeRegion;

    public ?Amount $fixed;

    public string $variable;
}
