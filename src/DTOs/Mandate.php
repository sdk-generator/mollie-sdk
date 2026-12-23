<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Mandate extends DTO
{
    public Link15 $_links;

    public string $createdAt;

    public string $customerId;

    public Detail $details;

    public string $id;

    public ?string $mandateReference;

    public string $method;

    public string $mode;

    public string $resource;

    public string $signatureDate;

    public string $status;
}
