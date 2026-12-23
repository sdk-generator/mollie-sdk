<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Lines;

use \MollieSDK\Collections\CancelOrderLineBodyLines;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    public CancelOrderLineBodyLines $lines;
}
