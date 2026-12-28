<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Detail3 extends DTO
{
    public string $consumerAccount;

    public string $consumerBic;

    public string $consumerName;

    public string $creditorIdentifier;

    public string $dueDate;

    public string $signatureDate;

    public string $transferReference;
}
