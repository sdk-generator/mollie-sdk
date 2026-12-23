<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link3 extends DTO
{
    public ?SelfModel $checkout;

    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $self;
}
