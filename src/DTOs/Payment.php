<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Payment extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Link9 $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public \MollieSDK\DTOs\Amount $amountChargedBack;
    public \MollieSDK\DTOs\Amount $amountRefunded;
    public \MollieSDK\DTOs\Amount $amountRemaining;
    public string $countryCode;
    public string $createdAt;
    public string $description;
    public \MollieSDK\DTOs\Detail2 $details;
    public string $id;
    public string $locale;
    public \MollieSDK\DTOs\Metadata $metadata;
    public string $method;
    public string $mode;
    public string $paidAt;
    public string $profileId;
    public string $redirectUrl;
    public string $resource;
    public string $restrictPaymentMethodsToCountry;
    public string $sequenceType;
    public \MollieSDK\DTOs\Amount $settlementAmount;
    public string $status;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link9($value) : parent::assignMember($name, $value),
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountChargedBack' => $value instanceof \stdClass ? $this->amountChargedBack = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountRefunded' => $value instanceof \stdClass ? $this->amountRefunded = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountRemaining' => $value instanceof \stdClass ? $this->amountRemaining = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'countryCode' => is_string($value) ? $this->countryCode = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'details' => $value instanceof \stdClass ? $this->details = new \MollieSDK\DTOs\Detail2($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \MollieSDK\DTOs\Metadata($value) : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'paidAt' => is_string($value) ? $this->paidAt = $value : parent::assignMember($name, $value),
            'profileId' => is_string($value) ? $this->profileId = $value : parent::assignMember($name, $value),
            'redirectUrl' => is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'restrictPaymentMethodsToCountry' => is_string($value) ? $this->restrictPaymentMethodsToCountry = $value : parent::assignMember($name, $value),
            'sequenceType' => is_string($value) ? $this->sequenceType = $value : parent::assignMember($name, $value),
            'settlementAmount' => $value instanceof \stdClass ? $this->settlementAmount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
