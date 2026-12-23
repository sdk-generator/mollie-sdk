<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\OrderLines;
use \SDKRuntime\Models\DTO;

final class Order extends DTO
{
    public Link3 $_links;

    public ?Amount $amount;

    public BillingAddress2 $billingAddress;

    public string $consumerDateOfBirth;

    public string $createdAt;

    public string $expiresAt;

    public string $id;

    public bool $isCancelable;

    public OrderLines $lines;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $mode;

    public string $orderNumber;

    public string $profileId;

    public string $redirectUrl;

    public string $resource;

    public ShippingAddress $shippingAddress;

    public bool $shopperCountryMustMatchBillingCountry;

    public string $status;

    public string $webhookUrl;
}
