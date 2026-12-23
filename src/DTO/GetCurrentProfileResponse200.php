<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetCurrentProfileResponse200 extends DTO
{
    public GetCurrentProfileResponse200Links $_links;

    public string $businessCategory;

    public int $categoryCode;

    public string $createdAt;

    public string $email;

    public string $id;

    public string $mode;

    public string $name;

    public string $phone;

    public string $resource;

    public string $status;

    public string $website;
}
