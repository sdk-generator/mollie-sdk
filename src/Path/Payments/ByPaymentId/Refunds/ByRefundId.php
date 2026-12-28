<?php
declare(strict_types=1);

namespace MollieSDK\Path\Payments\ByPaymentId\Refunds;

use \SDKRuntime\Request\UriParams;

final class ByRefundId extends UriParams
{
    public string $paymentId;

    public string $refundId;
}
