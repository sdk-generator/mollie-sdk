<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreatePaymentRefundBody extends DTO
{
    public ?Amount $amount;

    public string $description;

    public ?Metadata $metadata;
}
