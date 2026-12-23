<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Profiles\Me\Get\Response200;

use \MollieSDK\DTOs\SelfModel;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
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
