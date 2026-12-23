<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreatePaymentLinkBody extends DTO
{
    public ?Amount $amount;

    public string $description;

    public string $expiresAt;

    public string $redirectUrl;

    public string $webhookUrl;
}
