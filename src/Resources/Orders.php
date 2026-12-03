<?php

declare(strict_types=1);

namespace MollieSDK\Resources;

final class Orders extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/orders',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Orders\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List orders
     */
    public function get(): \MollieSDK\Responses\Orders\Get
    {
        /** @var \MollieSDK\Responses\Orders\Get $result */
        $result = $this->executeOperation(self::operation(self::GET));
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/orders',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Order',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Orders\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create order
     */
    public function post(\MollieSDK\Requests\Orders\Post $payload): \MollieSDK\DTOs\Order
    {
        /** @var \MollieSDK\DTOs\Order $result */
        $result = $this->executeBody(self::operation(self::POST), $payload);
        return $result;
    }

    private const array DELETE_BY_ORDER_ID = [
        'method' => 'DELETE',
        'path' => '/orders/{orderId}',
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
     * Cancel order
     */
    public function deleteByOrderId(string $orderId): void
    {
        $this->executeArguments(self::operation(self::DELETE_BY_ORDER_ID), path: ['orderId' => $orderId]);
        return;
    }

    private const array GET_BY_ORDER_ID = [
        'method' => 'GET',
        'path' => '/orders/{orderId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Orders\\ByOrderId\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get order
     */
    public function getByOrderId(string $orderId): \MollieSDK\Responses\Orders\ByOrderId\Get
    {
        /** @var \MollieSDK\Responses\Orders\ByOrderId\Get $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ORDER_ID), path: ['orderId' => $orderId]);
        return $result;
    }

    private const array PATCH_BY_ORDER_ID = [
        'method' => 'PATCH',
        'path' => '/orders/{orderId}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Order',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Orders\\ByOrderId\\Patch',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update order
     */
    public function patchByOrderId(string $orderId, \MollieSDK\Requests\Orders\ByOrderId\Patch $payload): \MollieSDK\DTOs\Order
    {
        /** @var \MollieSDK\DTOs\Order $result */
        $result = $this->executeBody(self::operation(self::PATCH_BY_ORDER_ID), $payload, path: ['orderId' => $orderId]);
        return $result;
    }
}
