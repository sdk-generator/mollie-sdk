<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Mandates\Get\Response200;

use \MollieSDK\Collections\ListMandatesResponse200EmbeddedMandates;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public ListMandatesResponse200EmbeddedMandates $mandates;
}
