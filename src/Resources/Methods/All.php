<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Methods;

final class All extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/methods/all',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\MethodList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List all payment methods
     */
    public function get(?\MollieSDK\Params\Query\Methods\All\Get $query = null): \MollieSDK\DTOs\MethodList
    {
        /** @var \MollieSDK\DTOs\MethodList $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
