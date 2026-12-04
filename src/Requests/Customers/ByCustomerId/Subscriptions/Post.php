<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Customers\ByCustomerId\Subscriptions;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Amount $amount;
    public string $description;
    public string $interval;
    public string $mandateId;
    public \MollieSDK\DTOs\Metadata $metadata;
    public string $startDate;
    public string $times;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'interval' => is_string($value) ? $this->interval = $value : parent::assignMember($name, $value),
            'mandateId' => is_string($value) ? $this->mandateId = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \MollieSDK\DTOs\Metadata($value) : parent::assignMember($name, $value),
            'startDate' => is_string($value) ? $this->startDate = $value : parent::assignMember($name, $value),
            'times' => is_string($value) ? $this->times = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
