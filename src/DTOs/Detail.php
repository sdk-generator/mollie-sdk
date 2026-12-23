<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Detail extends DTO
{
    public string $consumerAccount;

    public string $consumerBic;

    public string $consumerName;
}
