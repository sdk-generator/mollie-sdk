<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListMandatesResponse200 extends DTO
{
    public ListMandatesResponse200Embedded $_embedded;

    public Link2 $_links;

    public int $count;
}
