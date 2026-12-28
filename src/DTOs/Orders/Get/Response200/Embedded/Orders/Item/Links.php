<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item;

use \MollieSDK\DTOs\SelfModel;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public ?SelfModel $checkout;

    public ?SelfModel $dashboard;

    public ?SelfModel $self;
}
