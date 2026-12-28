<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentList extends DTO
{
    public Embedded $_embedded;

    public Link2 $_links;

    public int $count;
}
