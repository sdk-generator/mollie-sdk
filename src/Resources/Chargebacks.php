<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Chargebacks extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/chargebacks',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\ChargebackList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List chargebacks
     */
    public function get(): \MollieSDK\DTOs\ChargebackList
    {
        /** @var \MollieSDK\DTOs\ChargebackList $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }
}
