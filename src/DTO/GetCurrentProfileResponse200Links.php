<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetCurrentProfileResponse200Links extends DTO
{
    public ?SelfModel $chargebacks;

    public ?SelfModel $checkoutPreviewUrl;

    public ?SelfModel $dashboard;

    public ?SelfModel $documentation;

    public ?SelfModel $methods;

    public ?SelfModel $payments;

    public ?SelfModel $refunds;

    public ?SelfModel $self;
}
