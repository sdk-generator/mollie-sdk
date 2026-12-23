<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetPaymentResponse200Links extends DTO
{
    public ?SelfModel $captures;

    public ?SelfModel $changePaymentState;

    public ?SelfModel $checkout;

    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $self;
}
