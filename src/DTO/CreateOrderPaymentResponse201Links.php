<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateOrderPaymentResponse201Links extends DTO
{
    public ?SelfModel $checkout;

    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $order;

    public ?SelfModel $payOnline;

    public ?SelfModel $self;

    public ?SelfModel $status;
}
