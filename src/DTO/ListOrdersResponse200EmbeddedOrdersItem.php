<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\ListOrdersResponse200EmbeddedOrdersItemLines;
use \SDKRuntime\Models\DTO;

final class ListOrdersResponse200EmbeddedOrdersItem extends DTO
{
    public ListOrdersResponse200EmbeddedOrdersItemLinks $_links;

    public ?Amount $amount;

    public ?Amount $amountCaptured;

    public ?Amount $amountRefunded;

    public string $authorizedAt;

    public BillingAddress2 $billingAddress;

    public string $completedAt;

    public string $consumerDateOfBirth;

    public string $createdAt;

    public string $expiredAt;

    public string $expiresAt;

    public string $id;

    public bool $isCancelable;

    public ListOrdersResponse200EmbeddedOrdersItemLines $lines;

    public string $locale;

    public mixed $metadata;

    public ?string $method;

    public string $mode;

    public string $orderNumber;

    public string $paidAt;

    public string $profileId;

    public string $redirectUrl;

    public string $resource;

    public ListOrdersResponse200EmbeddedOrdersItemShippingAddress $shippingAddress;

    public bool $shopperCountryMustMatchBillingCountry;

    public string $status;

    public string $webhookUrl;
}
