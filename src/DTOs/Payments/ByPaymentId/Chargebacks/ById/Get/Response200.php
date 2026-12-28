<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Chargebacks\ById\Get;

use \MollieSDK\DTOs\{Amount, Link6};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Link6 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $id;

    public string $paymentId;

    public string $resource;

    public ?Amount $settlementAmount;
}
