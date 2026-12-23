<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId;

use \MollieSDK\DTOs\Metadata;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public string $description;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $redirectUrl;

    public string $webhookUrl;
}
