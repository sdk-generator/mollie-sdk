<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Customers\ByCustomerId;

final class Mandates extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/customers/{customerId}/mandates',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Customers\\ByCustomerId\\Mandates\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List mandates
     */
    public function get(string $customerId): \MollieSDK\Responses\Customers\ByCustomerId\Mandates\Get
    {
        /** @var \MollieSDK\Responses\Customers\ByCustomerId\Mandates\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['customerId' => $customerId]);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/customers/{customerId}/mandates',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Mandate',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Customers\\ByCustomerId\\Mandates\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create mandate
     */
    public function post(string $customerId, \MollieSDK\Requests\Customers\ByCustomerId\Mandates\Post $payload): \MollieSDK\DTOs\Mandate
    {
        /** @var \MollieSDK\DTOs\Mandate $result */
        $result = $this->executeBody(self::operation(self::POST), $payload, path: ['customerId' => $customerId]);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/customers/{customerId}/mandates/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
    ];

    /**
     * Revoke mandate
     */
    public function deleteById(\MollieSDK\PathParams\Customers\ByCustomerId\Mandates\ById $identifier): void
    {
        $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier);
        return;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/customers/{customerId}/mandates/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Mandate',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get mandate
     */
    public function getById(\MollieSDK\PathParams\Customers\ByCustomerId\Mandates\ById $identifier): \MollieSDK\DTOs\Mandate
    {
        /** @var \MollieSDK\DTOs\Mandate $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier);
        return $result;
    }
}
