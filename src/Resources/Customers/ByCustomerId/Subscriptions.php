<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Customers\ByCustomerId;

final class Subscriptions extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/customers/{customerId}/subscriptions',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\SubscriptionList',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List subscription
     */
    public function get(string $customerId): \MollieSDK\DTOs\SubscriptionList
    {
        /** @var \MollieSDK\DTOs\SubscriptionList $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['customerId' => $customerId]);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/customers/{customerId}/subscriptions',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Subscription',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Customers\\ByCustomerId\\Subscriptions\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create subscription
     */
    public function post(string $customerId, \MollieSDK\Requests\Customers\ByCustomerId\Subscriptions\Post $payload): \MollieSDK\DTOs\Subscription
    {
        /** @var \MollieSDK\DTOs\Subscription $result */
        $result = $this->executeBody(self::operation(self::POST), $payload, path: ['customerId' => $customerId]);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/customers/{customerId}/subscriptions/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Customers\\ByCustomerId\\Subscriptions\\ById\\Delete',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Cancel subscription
     */
    public function deleteById(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\ById $identifier): \MollieSDK\Responses\Customers\ByCustomerId\Subscriptions\ById\Delete
    {
        /** @var \MollieSDK\Responses\Customers\ByCustomerId\Subscriptions\ById\Delete $result */
        $result = $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/customers/{customerId}/subscriptions/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Subscription',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get subscription
     */
    public function getById(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\ById $identifier): \MollieSDK\DTOs\Subscription
    {
        /** @var \MollieSDK\DTOs\Subscription $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier);
        return $result;
    }

    private const array PATCH_BY_ID = [
        'method' => 'PATCH',
        'path' => '/customers/{customerId}/subscriptions/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Subscription',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Customers\\ByCustomerId\\Subscriptions\\ById\\Patch',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update subscription
     */
    public function patchById(\MollieSDK\PathParams\Customers\ByCustomerId\Subscriptions\ById $identifier, \MollieSDK\Requests\Customers\ByCustomerId\Subscriptions\ById\Patch $payload): \MollieSDK\DTOs\Subscription
    {
        /** @var \MollieSDK\DTOs\Subscription $result */
        $result = $this->executeBody(self::operation(self::PATCH_BY_ID), $payload, path: $identifier);
        return $result;
    }
}
