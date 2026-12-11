<?php

declare(strict_types=1);

namespace MollieSDK\PathParams\Payments\ByPaymentId\Chargebacks;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'paymentId',
    ];

    public string $id;
    public string $paymentId;

    public function __construct(string $id, string $paymentId)
    {
        $this->id = $id;
        $this->paymentId = $paymentId;
        $this->validateLevel('request');
    }
}
