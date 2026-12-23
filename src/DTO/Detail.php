<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Detail extends DTO
{
    public string $consumerAccount;

    public string $consumerBic;

    public string $consumerName;
}
