<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\ListMandatesResponse200EmbeddedMandates;
use \SDKRuntime\Models\DTO;

final class ListMandatesResponse200Embedded extends DTO
{
    public ListMandatesResponse200EmbeddedMandates $mandates;
}
