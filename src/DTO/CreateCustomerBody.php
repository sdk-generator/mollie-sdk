<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateCustomerBody extends DTO
{
    public string $email;

    public string $locale;

    public ?Metadata $metadata;

    public string $name;
}
