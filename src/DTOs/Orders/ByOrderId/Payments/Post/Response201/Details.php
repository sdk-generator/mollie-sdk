<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\ByOrderId\Payments\Post\Response201;

use \SDKRuntime\Models\DTO;

final class Details extends DTO
{
    public string $bankAccount;

    public string $bankBic;

    public string $bankName;

    public string $billingEmail;

    public string $transferReference;
}
