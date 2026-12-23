<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Link15 extends DTO
{
    public ?SelfModel $customer;

    public ?SelfModel $documentation;

    public ?SelfModel $self;
}
