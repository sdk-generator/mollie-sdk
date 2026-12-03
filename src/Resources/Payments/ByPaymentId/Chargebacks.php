<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Payments\ByPaymentId;

final class Chargebacks extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/payments/{paymentId}/chargebacks',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\ChargebackList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List payment chargebacks
     */
    public function get(string $paymentId): \MollieSDK\DTOs\ChargebackList
    {
        /** @var \MollieSDK\DTOs\ChargebackList $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['paymentId' => $paymentId]);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/payments/{paymentId}/chargebacks/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Payments\\ByPaymentId\\Chargebacks\\ById\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get payment chargeback
     */
    public function getById(\MollieSDK\PathParams\Payments\ByPaymentId\Chargebacks\ById $identifier): \MollieSDK\Responses\Payments\ByPaymentId\Chargebacks\ById\Get
    {
        /** @var \MollieSDK\Responses\Payments\ByPaymentId\Chargebacks\ById\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier);
        return $result;
    }
}
