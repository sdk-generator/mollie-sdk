<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Methods\ByMethodId\Get\Response200\Pricing;

use \MollieSDK\DTOs\Amount;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $description;

    public ?Amount $fixed;

    public string $variable;
}
