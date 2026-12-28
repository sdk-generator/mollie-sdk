<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Captures\Post;

use \MollieSDK\DTOs\{Amount, Link6};
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public Link6 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $description;

    public string $id;

    public string $mode;

    public string $paymentId;

    public string $resource;

    public string $status;
}
