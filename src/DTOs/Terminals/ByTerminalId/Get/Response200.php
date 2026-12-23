<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Terminals\ByTerminalId\Get;

use \MollieSDK\DTOs\Link5;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Link5 $_links;

    public string $brand;

    public string $createdAt;

    public string $currency;

    public string $description;

    public string $id;

    public string $model;

    public string $profileId;

    public string $serialNumber;

    public string $status;

    public string $updatedAt;
}
