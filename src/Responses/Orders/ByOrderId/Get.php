<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\ByOrderId;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Embedded $_embedded;
    public \MollieSDK\DTOs\Link12 $_links;
    public \MollieSDK\DTOs\Amount $amount;
    public \MollieSDK\DTOs\Amount $amountCaptured;
    public \MollieSDK\DTOs\Billing\Address3 $billingAddress;
    public string $consumerDateOfBirth;
    public string $createdAt;
    public string $id;
    public bool $isCancelable;
    public \MollieSDK\Collections\Order\LinesCollection $lines;
    public string $locale;
    public \MollieSDK\DTOs\Metadata $metadata;
    public string $method;
    public string $mode;
    public string $orderNumber;
    public string $paidAt;
    public string $profileId;
    public string $redirectUrl;
    public string $resource;
    public \MollieSDK\DTOs\ShippingAddress $shippingAddress;
    public bool $shopperCountryMustMatchBillingCountry;
    public string $status;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            '_embedded' => $value instanceof \stdClass ? $this->_embedded = new \MollieSDK\DTOs\Embedded($value) : parent::assignMember($name, $value),
            '_links' => $value instanceof \stdClass ? $this->_links = new \MollieSDK\DTOs\Link12($value) : parent::assignMember($name, $value),
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'amountCaptured' => $value instanceof \stdClass ? $this->amountCaptured = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'billingAddress' => $value instanceof \stdClass ? $this->billingAddress = new \MollieSDK\DTOs\Billing\Address3($value) : parent::assignMember($name, $value),
            'consumerDateOfBirth' => is_string($value) ? $this->consumerDateOfBirth = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'isCancelable' => is_bool($value) ? $this->isCancelable = $value : parent::assignMember($name, $value),
            'lines' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lines = new \MollieSDK\Collections\Order\LinesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MollieSDK\DTOs\Line::class)) : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \MollieSDK\DTOs\Metadata($value) : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = $value : parent::assignMember($name, $value),
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'paidAt' => is_string($value) ? $this->paidAt = $value : parent::assignMember($name, $value),
            'profileId' => is_string($value) ? $this->profileId = $value : parent::assignMember($name, $value),
            'redirectUrl' => is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'resource' => is_string($value) ? $this->resource = $value : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \MollieSDK\DTOs\ShippingAddress($value) : parent::assignMember($name, $value),
            'shopperCountryMustMatchBillingCountry' => is_bool($value) ? $this->shopperCountryMustMatchBillingCountry = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
