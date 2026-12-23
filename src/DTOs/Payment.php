<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Payment extends DTO
{
    public Link9 $_links;

    public ?Amount $amount;

    public ?Amount $amountChargedBack;

    public ?Amount $amountRefunded;

    public ?Amount $amountRemaining;

    public string $countryCode;

    public string $createdAt;

    public string $description;

    public Detail2 $details;

    public string $id;

    public string $locale;

    public ?Metadata $metadata;

    public string $method;

    public string $mode;

    public string $paidAt;

    public string $profileId;

    public string $redirectUrl;

    public string $resource;

    public string $restrictPaymentMethodsToCountry;

    public string $sequenceType;

    public ?Amount $settlementAmount;

    public string $status;

    public string $webhookUrl;
}
