<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateSubscriptionBody extends DTO
{
    public ?Amount $amount;

    public string $description;

    public string $interval;

    public string $times;
}
