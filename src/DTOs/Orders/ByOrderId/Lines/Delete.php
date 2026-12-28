<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Lines;

use \MollieSDK\Collections\Orders\ByOrderId\Lines\Delete\Lines;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    public Lines $lines;
}
