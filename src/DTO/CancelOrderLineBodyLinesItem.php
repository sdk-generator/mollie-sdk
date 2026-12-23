<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CancelOrderLineBodyLinesItem extends DTO
{
    public string $id;

    public mixed $quantity;
}
