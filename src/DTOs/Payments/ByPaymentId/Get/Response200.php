<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Get;

use \MollieSDK\DTOs\{Amount, Metadata};
use \MollieSDK\DTOs\Payments\ByPaymentId\Get\Response200\{Details, Links};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Links $_links;

    public ?Amount $amount;

    public ?Amount $amountCaptured;

    public ?Amount $amountRefunded;

    public ?Amount $amountRemaining;

    public string $authorizedAt;

    public string $captureBefore;

    public string $captureMode;

    public string $countryCode;

    public string $createdAt;

    public string $description;

    public Details $details;

    public string $expiredAt;

    public string $expiresAt;

    public string $id;

    public bool $isCancelable;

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
