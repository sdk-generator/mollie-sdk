<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Refund extends DTO
{
    public Link6 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $description;

    public string $id;

    public ?Metadata $metadata;

    public string $paymentId;

    public string $resource;

    public ?Amount $settlementAmount;

    public string $status;
}
