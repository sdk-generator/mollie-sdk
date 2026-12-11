<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Orders\ByOrderId\Shipments;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'orderId',
    ];

    public string $id;
    public string $orderId;

    public function __construct(string $id, string $orderId)
    {
        $this->id = $id;
        $this->orderId = $orderId;
        $this->validateLevel('request');
    }
}
