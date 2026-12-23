<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EmbeddedPaymentsItemLinks extends DTO
{
    public ?SelfModel $changePaymentState;

    public ?SelfModel $checkout;

    public ?SelfModel $customer;

    public ?SelfModel $dashboard;

    public ?SelfModel $mandate;

    public ?SelfModel $order;

    public ?SelfModel $refunds;

    public ?SelfModel $self;

    public ?SelfModel $subscription;
}
