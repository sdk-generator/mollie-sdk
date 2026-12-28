<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MethodList extends DTO
{
    public Embedded2 $_embedded;

    public Link5 $_links;

    public int $count;
}
