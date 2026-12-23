<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link16 extends DTO
{
    public ?SelfModel $customer;

    public ?SelfModel $documentation;

    public ?SelfModel $mandate;

    public ?SelfModel $profile;

    public ?SelfModel $self;
}
