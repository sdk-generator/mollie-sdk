<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Customers extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/customers',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Customers\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List customers
     */
    public function get(): \MollieSDK\Responses\Customers\Get
    {
        /** @var \MollieSDK\Responses\Customers\Get $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/customers',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Customer',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Customers\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create customer
     */
    public function post(\MollieSDK\Requests\Customers\Post $payload): \MollieSDK\DTOs\Customer
    {
        /** @var \MollieSDK\DTOs\Customer $result */
        $result = $this->executeBody(self::operation(self::POST), $payload);
        return $result;
    }

    private const array DELETE_BY_CUSTOMER_ID = [
        'method' => 'DELETE',
        'path' => '/customers/{customerId}',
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
     * Delete customer
     */
    public function deleteByCustomerId(string $customerId): void
    {
        $this->executeArguments(self::operation(self::DELETE_BY_CUSTOMER_ID), path: ['customerId' => $customerId]);
        return;
    }

    private const array GET_BY_CUSTOMER_ID = [
        'method' => 'GET',
        'path' => '/customers/{customerId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Customer',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get customer
     */
    public function getByCustomerId(string $customerId): \MollieSDK\DTOs\Customer
    {
        /** @var \MollieSDK\DTOs\Customer $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_CUSTOMER_ID), path: ['customerId' => $customerId]);
        return $result;
    }

    private const array PATCH_BY_CUSTOMER_ID = [
        'method' => 'PATCH',
        'path' => '/customers/{customerId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Customer',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Customers\\ByCustomerId\\Patch',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update customer
     */
    public function patchByCustomerId(string $customerId, \MollieSDK\Requests\Customers\ByCustomerId\Patch $payload): \MollieSDK\DTOs\Customer
    {
        /** @var \MollieSDK\DTOs\Customer $result */
        $result = $this->executeBody(self::operation(self::PATCH_BY_CUSTOMER_ID), $payload, path: ['customerId' => $customerId]);
        return $result;
    }
}
