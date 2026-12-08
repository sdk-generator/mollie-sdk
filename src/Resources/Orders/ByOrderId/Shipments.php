<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Orders\ByOrderId;

final class Shipments extends \MollieSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/orders/{orderId}/shipments',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\Responses\\Orders\\ByOrderId\\Shipments\\Get',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * List shipments
     */
    public function get(string $orderId): \MollieSDK\Responses\Orders\ByOrderId\Shipments\Get
    {
        /** @var \MollieSDK\Responses\Orders\ByOrderId\Shipments\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['orderId' => $orderId]);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/orders/{orderId}/shipments',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Shipment',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\DTOs\\Orders\\ByOrderId\\Shipments\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create shipment
     */
    public function post(string $orderId, \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post $body): \MollieSDK\DTOs\Shipment
    {
        /** @var \MollieSDK\DTOs\Shipment $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['orderId' => $orderId], body: $body);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/orders/{orderId}/shipments/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Shipment2',
        'responseMediaType' => 'application/hal+json',
    ];

    /**
     * Get shipment
     */
    public function getById(\MollieSDK\PathParams\Orders\ByOrderId\Shipments\ById $identifier): \MollieSDK\DTOs\Shipment2
    {
        /** @var \MollieSDK\DTOs\Shipment2 $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier);
        return $result;
    }

    private const array PATCH_BY_ID = [
        'method' => 'PATCH',
        'path' => '/orders/{orderId}/shipments/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Shipment',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\DTOs\\Orders\\ByOrderId\\Shipments\\ById\\Patch',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update shipment
     */
    public function patchById(\MollieSDK\PathParams\Orders\ByOrderId\Shipments\ById $identifier, \MollieSDK\DTOs\Orders\ByOrderId\Shipments\ById\Patch $body): \MollieSDK\DTOs\Shipment
    {
        /** @var \MollieSDK\DTOs\Shipment $result */
        $result = $this->executeInputs(self::operation(self::PATCH_BY_ID), path: $identifier, body: $body);
        return $result;
    }
}
