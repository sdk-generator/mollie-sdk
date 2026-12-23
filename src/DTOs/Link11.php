<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link11 extends DTO
{
    public ?SelfModel $paymentLink;

    public ?SelfModel $self;
}
