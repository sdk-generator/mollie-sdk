<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Profiles\Me\Get;

use \MollieSDK\DTOs\Profiles\Me\Get\Response200\Links;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Links $_links;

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
