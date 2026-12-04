<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Subscription extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link17 $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public string $createdAt;
    public string $customerId;
    public string $description;
    public string $id;
    public string $interval;
    public string $mandateId;
    public \MollieSDK\DTOs\Metadata $metadata;
    public mixed $method;
    public string $mode;
    public string $nextPaymentDate;
    public string $resource;
    public string $startDate;
    public string $status;
    public int $times;
    public int $timesRemaining;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link17($value) : parent::assignMember($name, $value),
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'interval' => is_string($value) ? $this->interval = $value : parent::assignMember($name, $value),
            'mandateId' => is_string($value) ? $this->mandateId = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \MollieSDK\DTOs\Metadata($value) : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'nextPaymentDate' => is_string($value) ? $this->nextPaymentDate = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'startDate' => is_string($value) ? $this->startDate = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'times' => is_int($value) ? $this->times = $value : parent::assignMember($name, $value),
            'timesRemaining' => is_int($value) ? $this->timesRemaining = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
