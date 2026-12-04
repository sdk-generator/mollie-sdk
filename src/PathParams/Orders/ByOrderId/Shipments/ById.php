<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Orders\ByOrderId\Shipments;

final class ById extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'orderId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
            'orderId' => 'orderId',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $id;
    public string $orderId;
}
