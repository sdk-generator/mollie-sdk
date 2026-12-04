<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\ByOrderId\Payments;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Responses\Orders\ByOrderId\Payments\Post\PaymentsLinksResponse $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public string $createdAt;
    public string $description;
    public \MollieSDK\Responses\Orders\ByOrderId\Payments\Post\PaymentsDetailsResponse $details;
    public string $expiresAt;
    public string $id;
    public bool $isCancelable;
    public string $locale;
    public mixed $metadata;
    public string $method;
    public string $mode;
    public string $orderId;
    public string $profileId;
    public string $redirectUrl;
    public string $resource;
    public string $sequenceType;
    public \MollieSDK\DTOs\Amount $settlementAmount;
    public string $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isCancelable' => is_bool($value) ? $this->isCancelable = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'orderId' => is_string($value) ? $this->orderId = $value : parent::assignMember($name, $value),
            'profileId' => is_string($value) ? $this->profileId = $value : parent::assignMember($name, $value),
            'redirectUrl' => is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'sequenceType' => is_string($value) ? $this->sequenceType = $value : parent::assignMember($name, $value),
            'settlementAmount' => $value instanceof \stdClass ? $this->settlementAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
