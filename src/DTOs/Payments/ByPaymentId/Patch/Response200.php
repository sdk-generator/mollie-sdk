<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Patch;

use \MollieSDK\DTOs\{Amount, Link3, Metadata};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Link3 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $description;

    public string $expiresAt;

    public string $id;

    public bool $isCancelable;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $mode;

    public string $profileId;

    public string $redirectUrl;

    public string $resource;

    public string $restrictPaymentMethodsToCountry;

    public string $sequenceType;

    public ?Amount $settlementAmount;

    public string $status;

    public string $webhookUrl;
}
