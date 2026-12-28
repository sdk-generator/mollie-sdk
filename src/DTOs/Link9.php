<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link9 extends DTO
{
    public ?SelfModel $changePaymentState;

    public ?SelfModel $chargebacks;

    public ?SelfModel $dashboard;

    public ?SelfModel $self;
}
