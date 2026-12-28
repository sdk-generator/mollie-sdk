<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Embedded\Payments;

use \MollieSDK\DTOs\{Amount, Detail3, Metadata2};
use \MollieSDK\DTOs\Embedded\Payments\Item\Links;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Links $_links;

    public ?Amount $amount;

    public ?Amount $amountRefunded;

    public ?Amount $amountRemaining;

    public string $countryCode;

    public string $createdAt;

    public string $customerId;

    public string $description;

    public Detail3 $details;

    public string $expiredAt;

    public string $expiresAt;

    public string $id;

    public bool $isCancelable;

    public string $locale;

    public string $mandateId;

    public ?Metadata2 $metadata;

    public ?string $method;

    public string $mode;

    public string $orderId;

    public string $paidAt;

    public string $profileId;

    public ?string $redirectUrl;

    public string $resource;

    public string $restrictPaymentMethodsToCountry;

    public string $sequenceType;

    public ?Amount $settlementAmount;

    public string $status;

    public string $subscriptionId;

    public string $webhookUrl;
}
