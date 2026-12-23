<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions;

use \MollieSDK\DTOs\{Amount, Metadata};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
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
