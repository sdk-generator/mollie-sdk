<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListOrdersResponse200EmbeddedOrdersItemLinks extends DTO
{
    public ?SelfModel $checkout;

    public ?SelfModel $dashboard;

    public ?SelfModel $self;
}
