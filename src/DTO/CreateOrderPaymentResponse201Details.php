<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateOrderPaymentResponse201Details extends DTO
{
    public string $bankAccount;

    public string $bankBic;

    public string $bankName;

    public string $billingEmail;

    public string $transferReference;
}
