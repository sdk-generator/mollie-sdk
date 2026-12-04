<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Terminals\Get\Embedded;

final class EmbeddedTerminalsResponse extends \SDKGenerator\Runtime\DTO
{
    public string $brand;
    public string $createdAt;
    public string $currency;
    public ?string $description;
    public string $id;
    public string $model;
    public string $profileId;
    public string $serialNumber;
    public string $status;
    public string $updatedAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'brand' => is_string($value) ? $this->brand = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'description' => $value === null || is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'model' => is_string($value) ? $this->model = $value : parent::assignMember($name, $value),
            'profileId' => is_string($value) ? $this->profileId = $value : parent::assignMember($name, $value),
            'serialNumber' => is_string($value) ? $this->serialNumber = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'updatedAt' => is_string($value) ? $this->updatedAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
