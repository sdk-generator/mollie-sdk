<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link7 extends DTO
{
    public ?SelfModel $payment;

    public ?SelfModel $self;
}
