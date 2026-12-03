<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Payments\ByPaymentId\Refunds;

final class ByRefundId extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'paymentId',
        'refundId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'paymentId' => 'paymentId',
            'refundId' => 'refundId',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $paymentId;
    public string $refundId;
}
