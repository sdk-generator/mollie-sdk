<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateOrderRefundResponse201 extends DTO
{
    public Link8 $_links;

    public string $detail;

    public string $field;

    public int $status;

    public string $title;
}
