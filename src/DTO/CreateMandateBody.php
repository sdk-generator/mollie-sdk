<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateMandateBody extends DTO
{
    public string $consumerAccount;

    public string $consumerBic;

    public string $consumerName;

    public string $mandateReference;

    public string $method;

    public string $signatureDate;
}
