<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link12 extends DTO
{
    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $self;
}
