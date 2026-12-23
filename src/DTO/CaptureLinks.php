<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CaptureLinks extends DTO
{
    public ?SelfModel $documentation;

    public ?SelfModel $payment;

    public ?SelfModel $self;

    public ?SelfModel $shipment;
}
