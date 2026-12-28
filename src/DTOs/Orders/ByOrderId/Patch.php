<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId;

use \MollieSDK\DTOs\{BillingAddress2, Metadata, ShippingAddress};
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public BillingAddress2 $billingAddress;

    public ?Metadata $metadata;

    public string $orderNumber;

    public string $redirectUrl;

    public ShippingAddress $shippingAddress;

    public string $webhookUrl;
}
