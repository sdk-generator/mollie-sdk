<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Methods extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/methods',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\MethodList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List payment methods
     */
    public function get(?\MollieSDK\GetParams\Methods $params = null): \MollieSDK\DTOs\MethodList
    {
        /** @var \MollieSDK\DTOs\MethodList $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_METHOD_ID = [
        'method' => 'GET',
        'path' => '/methods/{methodId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Methods\\ByMethodId\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get method
     */
    public function getByMethodId(string $methodId): \MollieSDK\Responses\Methods\ByMethodId\Get
    {
        /** @var \MollieSDK\Responses\Methods\ByMethodId\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_METHOD_ID), path: ['methodId' => $methodId]);
        return $result;
    }
}
