<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link10 extends DTO
{
    public ?SelfModel $documentation;

    public ?SelfModel $paymentLink;

    public ?SelfModel $self;
}
