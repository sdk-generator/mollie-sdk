<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreatePaymentBody extends DTO
{
    public ?Amount $amount;

    public BillingAddress $billingAddress;

    public string $cancelUrl;

    public string $description;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $redirectUrl;

    public string $webhookUrl;
}
