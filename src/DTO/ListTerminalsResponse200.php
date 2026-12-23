<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListTerminalsResponse200 extends DTO
{
    public ListTerminalsResponse200Embedded $_embedded;

    public Link2 $_links;

    public int $count;
}
