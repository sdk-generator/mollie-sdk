<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RequestApplePayPaymentSessionBody extends DTO
{
    public string $domain;

    public string $validationUrl;
}
