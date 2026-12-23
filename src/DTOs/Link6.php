<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link6 extends DTO
{
    public ?SelfModel $documentation;

    public ?SelfModel $payment;

    public ?SelfModel $self;
}
