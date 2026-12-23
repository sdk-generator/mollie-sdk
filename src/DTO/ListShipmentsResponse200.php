<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListShipmentsResponse200 extends DTO
{
    public ListShipmentsResponse200Embedded $_embedded;

    public Link8 $_links;

    public int $count;
}
