<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions\ById\Delete;

use \MollieSDK\DTOs\{Amount, Metadata};
use \MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions\ById\Delete\Response200\Links;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Links $_links;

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
