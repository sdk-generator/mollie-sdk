<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\CancelOrderLineBodyLines;
use \SDKRuntime\Models\DTO;

final class CancelOrderLineBody extends DTO
{
    public CancelOrderLineBodyLines $lines;
}
