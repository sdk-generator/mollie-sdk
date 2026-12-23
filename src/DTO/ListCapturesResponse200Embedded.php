<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\ListCapturesResponse200EmbeddedCaptures;
use \SDKRuntime\Models\DTO;

final class ListCapturesResponse200Embedded extends DTO
{
    public ListCapturesResponse200EmbeddedCaptures $captures;
}
