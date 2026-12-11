<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Payments\ByPaymentId\Refunds;

final class ByRefundId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'paymentId',
        'refundId',
    ];

    public string $paymentId;
    public string $refundId;

    public function __construct(string $paymentId, string $refundId)
    {
        $this->paymentId = $paymentId;
        $this->refundId = $refundId;
        $this->validateLevel('request');
    }
}
