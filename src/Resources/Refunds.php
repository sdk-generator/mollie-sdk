<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Refunds extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/refunds',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\RefundList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List refunds
     */
    public function get(): \MollieSDK\DTOs\RefundList
    {
        /** @var \MollieSDK\DTOs\RefundList $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }
}
