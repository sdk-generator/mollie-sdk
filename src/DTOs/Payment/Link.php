<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Payment;

final class Link extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link10 $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public string $createdAt;
    public string $description;
    public string $expiresAt;
    public string $id;
    public string $mode;
    public ?string $paidAt;
    public string $profileId;
    public string $redirectUrl;
    public string $resource;
    public ?string $updatedAt;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link10($value) : parent::assignMember($name, $value),
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'paidAt' => $value === null || is_string($value) ? $this->paidAt = $value : parent::assignMember($name, $value),
            'profileId' => is_string($value) ? $this->profileId = $value : parent::assignMember($name, $value),
            'redirectUrl' => is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'updatedAt' => $value === null || is_string($value) ? $this->updatedAt = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
