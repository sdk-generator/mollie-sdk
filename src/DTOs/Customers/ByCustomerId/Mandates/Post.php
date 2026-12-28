<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Mandates;

use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $consumerAccount;

    public string $consumerBic;

    public string $consumerName;

    public string $mandateReference;

    public string $method;

    public string $signatureDate;
}
