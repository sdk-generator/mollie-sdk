<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Orders\ByOrderId;

final class Lines extends \MollieSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/orders/{orderId}/lines',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Orders\\ByOrderId\\Lines\\Delete',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Cancel order line
     */
    public function delete(string $orderId, \MollieSDK\Requests\Orders\ByOrderId\Lines\Delete $payload): void
    {
        $this->executeBody(self::operation(self::DELETE), $payload, path: ['orderId' => $orderId]);
        return;
    }

    private const array PATCH_BY_ID = [
        'method' => 'PATCH',
        'path' => '/orders/{orderId}/lines/{id}',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'responseType' => '\\MollieSDK\\DTOs\\Order',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\Requests\\Orders\\ByOrderId\\Lines\\ById\\Patch',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update order line
     */
    public function patchById(\MollieSDK\PathParams\Orders\ByOrderId\Lines\ById $identifier, \MollieSDK\Requests\Orders\ByOrderId\Lines\ById\Patch $payload): \MollieSDK\DTOs\Order
    {
        /** @var \MollieSDK\DTOs\Order $result */
        $result = $this->executeBody(self::operation(self::PATCH_BY_ID), $payload, path: $identifier);
        return $result;
    }
}
