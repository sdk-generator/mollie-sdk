<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CancelSubscriptionResponse200 extends DTO
{
    public CancelSubscriptionResponse200Links $_links;

    public ?Amount $amount;

    public string $canceledAt;

    public string $createdAt;

    public string $customerId;

    public string $description;

    public string $id;

    public string $interval;

    public ?Metadata $metadata;

    public mixed $method;

    public string $mode;

    public string $resource;

    public string $startDate;

    public string $status;

    public int $times;

    public int $timesRemaining;

    public string $webhookUrl;
}
