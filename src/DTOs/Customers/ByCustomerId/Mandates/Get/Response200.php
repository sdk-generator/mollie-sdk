<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Mandates\Get;

use \MollieSDK\DTOs\Link2;
use \MollieSDK\DTOs\Customers\ByCustomerId\Mandates\Get\Response200\Embedded;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Embedded $_embedded;

    public Link2 $_links;

    public int $count;
}
