<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments;

use \MollieSDK\DTOs\{Amount, BillingAddress, Metadata};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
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
