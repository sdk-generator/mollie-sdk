<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Payments\ByPaymentId\Captures;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link6 $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public string $createdAt;
    public string $description;
    public string $id;
    public string $mode;
    public string $paymentId;
    public string $resource;
    public string $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link6($value) : parent::assignMember($name, $value),
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'paymentId' => is_string($value) ? $this->paymentId = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
