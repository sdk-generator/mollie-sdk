<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Link extends DTO
{
    public ?SelfModel $changePaymentState;

    public ?SelfModel $checkout;

    public ?SelfModel $customer;

    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $mandate;

    public ?SelfModel $self;
}
