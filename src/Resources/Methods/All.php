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
        'querySerialization' => [
            'include' => 'multi',
        ],
    ];

    /**
     * List all payment methods
     */
    public function get(?\MollieSDK\GetParams\Methods\All $params = null): \MollieSDK\DTOs\MethodList
    {
        /** @var \MollieSDK\DTOs\MethodList $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
