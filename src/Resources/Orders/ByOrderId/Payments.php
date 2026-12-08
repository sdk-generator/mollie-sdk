<?php

declare(strict_types=1);

namespace MollieSDK\Resources\Orders\ByOrderId;

final class Payments extends \MollieSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/orders/{orderId}/payments',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\MollieSDK\\Responses\\Orders\\ByOrderId\\Payments\\Post',
        'responseMediaType' => 'application/hal+json',
        'requestBody' => [
            'type' => '\\MollieSDK\\DTOs\\Orders\\ByOrderId\\Payments\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create order payment
     */
    public function post(string $orderId, \MollieSDK\DTOs\Orders\ByOrderId\Payments\Post $body): \MollieSDK\Responses\Orders\ByOrderId\Payments\Post
    {
        /** @var \MollieSDK\Responses\Orders\ByOrderId\Payments\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['orderId' => $orderId], body: $body);
        return $result;
    }
}
