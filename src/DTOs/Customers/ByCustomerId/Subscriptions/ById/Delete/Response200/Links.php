<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Customers\ByCustomerId\Subscriptions\ById\Delete\Response200;

use \MollieSDK\DTOs\SelfModel;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public ?SelfModel $customer;

    public ?SelfModel $documentation;

    public ?SelfModel $payments;

    public ?SelfModel $profile;

    public ?SelfModel $self;
}
