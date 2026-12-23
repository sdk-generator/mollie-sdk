<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListOrdersResponse200EmbeddedOrdersItemLinesItemLinks extends DTO
{
    public ?SelfModel $imageUrl;

    public ?SelfModel $productUrl;
}
