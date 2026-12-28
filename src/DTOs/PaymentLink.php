<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentLink extends DTO
{
    public Link10 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $description;

    public string $expiresAt;

    public string $id;

    public string $mode;

    public ?string $paidAt;

    public string $profileId;

    public string $redirectUrl;

    public string $resource;

    public ?string $updatedAt;

    public string $webhookUrl;
}
