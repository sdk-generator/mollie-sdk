<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'id',
    ];

    public string $customerId;
    public string $id;

    public function __construct(string $customerId, string $id)
    {
        $this->customerId = $customerId;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
