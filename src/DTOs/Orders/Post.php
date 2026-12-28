<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders;

use \MollieSDK\Collections\Orders\Post\Lines;
use \MollieSDK\DTOs\{Amount, BillingAddress2, Metadata, ShippingAddress};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ?Amount $amount;

    public BillingAddress2 $billingAddress;

    public string $consumerDateOfBirth;

    public Lines $lines;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $orderNumber;

    public string $redirectUrl;

    public ShippingAddress $shippingAddress;

    public string $webhookUrl;
}
