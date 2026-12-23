<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateOrderBody extends DTO
{
    public BillingAddress2 $billingAddress;

    public ?Metadata $metadata;

    public string $orderNumber;

    public string $redirectUrl;

    public ShippingAddress $shippingAddress;

    public string $webhookUrl;
}
