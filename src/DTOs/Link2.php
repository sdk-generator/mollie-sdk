<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link2 extends DTO
{
    public ?SelfModel $documentation;

    public ?SelfModel $next;

    public ?SelfModel $previous;

    public ?SelfModel $self;
}
