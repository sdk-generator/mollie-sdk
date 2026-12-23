<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListTerminalsResponse200EmbeddedTerminalsItem extends DTO
{
    public string $brand;

    public string $createdAt;

    public string $currency;

    public ?string $description;

    public string $id;

    public string $model;

    public string $profileId;

    public string $serialNumber;

    public string $status;

    public string $updatedAt;
}
