<?php
declare(strict_types=1);

namespace MollieSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class PaymentIdRefundIdPath extends UriParams
{
    #[Required]
    public string $paymentId;

    #[Required]
    public string $refundId;
}
