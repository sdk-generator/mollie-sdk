<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\Post;

use \MollieSDK\DTOs\{Amount, Link, Metadata};
use \MollieSDK\DTOs\Payments\Post\Response201\Details;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public Link $_links;

    public ?Amount $amount;

    public ?Amount $amountCaptured;

    public string $captureDelay;

    public string $captureMode;

    public string $createdAt;

    public string $customerId;

    public string $description;

    public Details $details;

    public string $expiresAt;

    public string $id;

    public bool $isCancelable;

    public string $locale;

    public string $mandateId;

    public ?Metadata $metadata;

    public ?string $method;

    public string $mode;

    public string $profileId;

    public ?string $redirectUrl;

    public string $resource;

    public string $sequenceType;

    public ?Amount $settlementAmount;

    public string $status;

    public string $webhookUrl;
}
