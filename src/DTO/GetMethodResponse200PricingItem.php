<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetMethodResponse200PricingItem extends DTO
{
    public string $description;

    public ?Amount $fixed;

    public string $variable;
}
