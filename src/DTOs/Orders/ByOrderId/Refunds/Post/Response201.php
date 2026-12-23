<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Refunds\Post;

use \MollieSDK\DTOs\Link8;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public Link8 $_links;

    public string $detail;

    public string $field;

    public int $status;

    public string $title;
}
