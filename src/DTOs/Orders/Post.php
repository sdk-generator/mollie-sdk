<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders;

use \MollieSDK\Collections\CreateOrderBodyLines;
use \MollieSDK\DTOs\{Amount, BillingAddress2, Metadata, ShippingAddress};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ?Amount $amount;

    public BillingAddress2 $billingAddress;

    public string $consumerDateOfBirth;

    public CreateOrderBodyLines $lines;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $orderNumber;

    public string $redirectUrl;

    public ShippingAddress $shippingAddress;

    public string $webhookUrl;
}
