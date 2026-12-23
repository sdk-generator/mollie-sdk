<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateSubscriptionBody extends DTO
{
    public ?Amount $amount;

    public string $description;

    public string $interval;

    public string $mandateId;

    public ?Metadata $metadata;

    public string $startDate;

    public string $times;

    public string $webhookUrl;
}
