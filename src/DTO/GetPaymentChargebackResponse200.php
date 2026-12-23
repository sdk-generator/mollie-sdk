<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetPaymentChargebackResponse200 extends DTO
{
    public Link6 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $id;

    public string $paymentId;

    public string $resource;

    public ?Amount $settlementAmount;
}
