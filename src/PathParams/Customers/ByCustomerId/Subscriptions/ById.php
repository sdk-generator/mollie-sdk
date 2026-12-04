<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions;

final class ById extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'id',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'customerId' => 'customerId',
            'id' => 'id',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $customerId;
    public string $id;
}
