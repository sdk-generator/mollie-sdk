<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CancelSubscriptionResponse200Links extends DTO
{
    public ?SelfModel $customer;

    public ?SelfModel $documentation;

    public ?SelfModel $payments;

    public ?SelfModel $profile;

    public ?SelfModel $self;
}
