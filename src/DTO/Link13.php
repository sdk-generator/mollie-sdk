<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Link13 extends DTO
{
    public ?SelfModel $documentation;

    public ?SelfModel $order;

    public ?SelfModel $self;
}
