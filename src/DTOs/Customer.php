<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Customer extends DTO
{
    public Link12 $_links;

    public string $createdAt;

    public string $email;

    public string $id;

    public string $locale;

    public ?Metadata $metadata;

    public string $mode;

    public string $name;

    public string $resource;
}
