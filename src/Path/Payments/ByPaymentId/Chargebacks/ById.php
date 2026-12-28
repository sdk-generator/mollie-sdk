<?php
declare(strict_types=1);

namespace MollieSDK\Path\Payments\ByPaymentId\Chargebacks;

use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    public string $id;

    public string $paymentId;
}
