<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Orders;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\DTOs\Amount $amount;
    public \MollieSDK\DTOs\Billing\Address2 $billingAddress;
    public string $consumerDateOfBirth;
    public \MollieSDK\Collections\Orders\Post\OrdersLinesCollection $lines;
    public string $locale;
    public \MollieSDK\DTOs\Metadata $metadata;
    public string $method;
    public string $orderNumber;
    public string $redirectUrl;
    public \MollieSDK\DTOs\ShippingAddress $shippingAddress;
    public string $webhookUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \MollieSDK\DTOs\Amount($value) : parent::assignMember($name, $value),
            'billingAddress' => $value instanceof \stdClass ? $this->billingAddress = new \MollieSDK\DTOs\Billing\Address2($value) : parent::assignMember($name, $value),
            'consumerDateOfBirth' => is_string($value) ? $this->consumerDateOfBirth = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \MollieSDK\DTOs\Metadata($value) : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'redirectUrl' => is_string($value) ? $this->redirectUrl = $value : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \MollieSDK\DTOs\ShippingAddress($value) : parent::assignMember($name, $value),
            'webhookUrl' => is_string($value) ? $this->webhookUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
