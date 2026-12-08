<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Orders\ByOrderId;

final class Refunds extends \MollieSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/orders/{orderId}/refunds',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\Responses\\Orders\\ByOrderId\\Refunds\\Post',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\DTOs\\Orders\\ByOrderId\\Refunds\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create order refund
     */
    public function post(string $orderId, \MollieSDK\DTOs\Orders\ByOrderId\Refunds\Post $body): \MollieSDK\Responses\Orders\ByOrderId\Refunds\Post
    {
        /** @var \MollieSDK\Responses\Orders\ByOrderId\Refunds\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['orderId' => $orderId], body: $body);
        return $result;
    }
}
