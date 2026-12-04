<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Payments\ByPaymentId\Chargebacks;

final class ById extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'paymentId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
            'paymentId' => 'paymentId',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $id;
    public string $paymentId;
}
