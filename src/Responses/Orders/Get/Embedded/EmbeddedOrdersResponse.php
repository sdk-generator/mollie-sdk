<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get\Embedded;

final class EmbeddedOrdersResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\OrdersItemLinksResponse $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public \MollieSDK\DTOs\Amount $amountCaptured;
    public \MollieSDK\DTOs\Amount $amountRefunded;
    public string $authorizedAt;
    public \MollieSDK\DTOs\Billing\Address2 $billingAddress;
    public string $completedAt;
    public string $consumerDateOfBirth;
    public string $createdAt;
    public string $expiredAt;
    public string $expiresAt;
    public string $id;
    public bool $isCancelable;
    public \MollieSDK\Collections\Responses\Orders\Get\Embedded\OrdersItem\OrdersItemLinesResponseArray $lines;
    public string $locale;
    public mixed $metadata;
    public ?string $method;
    public string $mode;
    public string $orderNumber;
    public string $paidAt;
    public string $profileId;
    public string $redirectUrl;
    public string $resource;
    public \MollieSDK\Responses\Orders\Get\Embedded\OrdersItem\ShippingAddressResponse $shippingAddress;
    public bool $shopperCountryMustMatchBillingCountry;
    public string $status;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountCaptured' => $value instanceof \stdClass ? $this->amountCaptured = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountRefunded' => $value instanceof \stdClass ? $this->amountRefunded = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'authorizedAt' => is_string($value) ? $this->authorizedAt = $value : parent::assignMember($name, $value),
            'billingAddress' => $value instanceof \stdClass ? $this->billingAddress = new \MollieSDK\DTOs\Billing\Address2($value) : parent::assignMember($name, $value),
            'completedAt' => is_string($value) ? $this->completedAt = $value : parent::assignMember($name, $value),
            'consumerDateOfBirth' => is_string($value) ? $this->consumerDateOfBirth = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'expiredAt' => is_string($value) ? $this->expiredAt = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isCancelable' => is_bool($value) ? $this->isCancelable = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'method' => $value === null || is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'paidAt' => is_string($value) ? $this->paidAt = $value : parent::assignMember($name, $value),
            'profileId' => is_string($value) ? $this->profileId = $value : parent::assignMember($name, $value),
            'redirectUrl' => is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'shopperCountryMustMatchBillingCountry' => is_bool($value) ? $this->shopperCountryMustMatchBillingCountry = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
