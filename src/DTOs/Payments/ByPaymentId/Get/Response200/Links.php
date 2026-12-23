<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Get\Response200;

use \MollieSDK\DTOs\SelfModel;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public ?SelfModel $captures;

    public ?SelfModel $changePaymentState;

    public ?SelfModel $checkout;

    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $self;
}
