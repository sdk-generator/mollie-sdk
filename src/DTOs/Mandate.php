<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Mandate extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link15 $_links;
    public string $createdAt;
    public string $customerId;
    public \MollieSDK\DTOs\Detail $details;
    public string $id;
    public ?string $mandateReference;
    public string $method;
    public string $mode;
    public string $resource;
    public string $signatureDate;
    public string $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link15($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'details' => $value instanceof \stdClass ? $this->details = new \MollieSDK\DTOs\Detail($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'mandateReference' => $value === null || is_string($value) ? $this->mandateReference = $value : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'signatureDate' => is_string($value) ? $this->signatureDate = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
