<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\GetOrderResponse200Lines;
use \SDKRuntime\Models\DTO;

final class GetOrderResponse200 extends DTO
{
    public Embedded $_embedded;

    public Link12 $_links;

    public ?Amount $amount;

    public ?Amount $amountCaptured;

    public BillingAddress3 $billingAddress;

    public string $consumerDateOfBirth;

    public string $createdAt;

    public string $id;

    public bool $isCancelable;

    public GetOrderResponse200Lines $lines;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $mode;

    public string $orderNumber;

    public string $paidAt;

    public string $profileId;

    public string $redirectUrl;

    public string $resource;

    public ShippingAddress $shippingAddress;

    public bool $shopperCountryMustMatchBillingCountry;

    public string $status;

    public string $webhookUrl;
}
