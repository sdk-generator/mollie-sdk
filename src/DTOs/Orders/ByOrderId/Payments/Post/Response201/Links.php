<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Payments\Post\Response201;

use \MollieSDK\DTOs\SelfModel;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public ?SelfModel $checkout;

    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $order;

    public ?SelfModel $payOnline;

    public ?SelfModel $self;

    public ?SelfModel $status;
}
