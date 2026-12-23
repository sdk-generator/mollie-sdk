<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Embedded2MethodsItemPricingItem extends DTO
{
    public string $description;

    public string $feeRegion;

    public ?Amount $fixed;

    public string $variable;
}
