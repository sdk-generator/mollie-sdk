<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\CreateOrderBodyLines;
use \SDKRuntime\Models\DTO;

final class CreateOrderBody extends DTO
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
