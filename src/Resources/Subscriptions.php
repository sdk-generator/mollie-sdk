<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Subscriptions extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/subscriptions',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\SubscriptionList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List all subscription
     */
    public function get(): \MollieSDK\DTOs\SubscriptionList
    {
        /** @var \MollieSDK\DTOs\SubscriptionList $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }
}
