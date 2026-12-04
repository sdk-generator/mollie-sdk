<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Payments;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public \MollieSDK\DTOs\Amount $amountCaptured;
    public string $captureDelay;
    public string $captureMode;
    public string $createdAt;
    public string $customerId;
    public string $description;
    public \MollieSDK\Responses\Payments\Post\PaymentsDetailsResponse $details;
    public string $expiresAt;
    public string $id;
    public bool $isCancelable;
    public string $locale;
    public string $mandateId;
    public ?\MollieSDK\DTOs\Metadata $metadata;
    public ?string $method;
    public string $mode;
    public string $profileId;
    public ?string $redirectUrl;
    public string $resource;
    public string $sequenceType;
    public \MollieSDK\DTOs\Amount $settlementAmount;
    public string $status;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link($value) : parent::assignMember($name, $value),
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountCaptured' => $value instanceof \stdClass ? $this->amountCaptured = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'captureDelay' => is_string($value) ? $this->captureDelay = $value : parent::assignMember($name, $value),
            'captureMode' => is_string($value) ? $this->captureMode = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isCancelable' => is_bool($value) ? $this->isCancelable = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'mandateId' => is_string($value) ? $this->mandateId = $value : parent::assignMember($name, $value),
            'metadata' => $value === null || $value instanceof \stdClass ? $this->metadata = $value === null ? null : new \MollieSDK\DTOs\Metadata($value) : parent::assignMember($name, $value),
            'method' => $value === null || is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'profileId' => is_string($value) ? $this->profileId = $value : parent::assignMember($name, $value),
            'redirectUrl' => $value === null || is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'sequenceType' => is_string($value) ? $this->sequenceType = $value : parent::assignMember($name, $value),
            'settlementAmount' => $value instanceof \stdClass ? $this->settlementAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
