<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateOrderPaymentResponse201 extends DTO
{
    public CreateOrderPaymentResponse201Links $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $description;

    public CreateOrderPaymentResponse201Details $details;

    public string $expiresAt;

    public string $id;

    public bool $isCancelable;

    public string $locale;

    public mixed $metadata;

    public string $method;

    public string $mode;

    public string $orderId;

    public string $profileId;

    public string $redirectUrl;

    public string $resource;

    public string $sequenceType;

    public ?Amount $settlementAmount;

    public string $status;
}
