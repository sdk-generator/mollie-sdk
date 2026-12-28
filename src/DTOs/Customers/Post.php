<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers;

use \MollieSDK\DTOs\Metadata;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $email;

    public string $locale;

    public ?Metadata $metadata;

    public string $name;
}
