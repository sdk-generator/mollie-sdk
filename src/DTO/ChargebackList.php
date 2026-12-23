<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ChargebackList extends DTO
{
    public Embedded5 $_embedded;

    public Link2 $_links;

    public int $count;
}
