<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Embedded\Payments\Item;

use \MollieSDK\DTOs\SelfModel;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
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
