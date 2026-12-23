<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Capture;

use \MollieSDK\DTOs\SelfModel;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public ?SelfModel $documentation;

    public ?SelfModel $payment;

    public ?SelfModel $self;

    public ?SelfModel $shipment;
}
