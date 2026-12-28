<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\PaymentLinks;

use \MollieSDK\DTOs\Amount;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ?Amount $amount;

    public string $description;

    public string $expiresAt;

    public string $redirectUrl;

    public string $webhookUrl;
}
