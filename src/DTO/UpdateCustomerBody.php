<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateCustomerBody extends DTO
{
    public string $email;
}
