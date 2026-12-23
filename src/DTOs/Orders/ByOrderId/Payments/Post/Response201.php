<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Payments\Post;

use \MollieSDK\DTOs\Amount;
use \MollieSDK\DTOs\Orders\ByOrderId\Payments\Post\Response201\{Details, Links};
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public Links $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $description;

    public Details $details;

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
