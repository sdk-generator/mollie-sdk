<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListCapturesResponse200 extends DTO
{
    public ListCapturesResponse200Embedded $_embedded;

    public Link2 $_links;

    public int $count;
}
