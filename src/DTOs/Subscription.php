<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Subscription extends DTO
{
    public Link17 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $customerId;

    public string $description;

    public string $id;

    public string $interval;

    public string $mandateId;

    public ?Metadata $metadata;

    public mixed $method;

    public string $mode;

    public string $nextPaymentDate;

    public string $resource;

    public string $startDate;

    public string $status;

    public int $times;

    public int $timesRemaining;

    public string $webhookUrl;
}
